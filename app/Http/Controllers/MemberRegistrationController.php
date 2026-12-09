<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class MemberRegistrationController extends Controller
{
    /**
     * Show registration landing page.
     */
    public function index()
    {
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        session(['reg_captcha_answer' => $num1 + $num2]);

        return view('public.register', [
            'num1' => $num1,
            'num2' => $num2,
            'googleRecaptchaKey' => config('services.recaptcha.site_key') ?? env('RECAPTCHA_SITE_KEY'),
        ]);
    }

    /**
     * Show dedicated registration form.
     */
    public function create()
    {
        return $this->index();
    }

    /**
     * Show club guidelines page.
     */
    public function guidelines()
    {
        return view('public.guidelines');
    }

    /**
     * Handle public registration submission.
     */
    public function store(Request $request)
    {
        // 0. Hidden honeypot field: real people never fill it, bots usually do.
        //    Named and marked read-only so browsers' autofill (e.g. a saved "website") can't fill it.
        if (filled($request->input('cfc_hp_note'))) {
            \App\Support\SecurityLog::write('রেজিস্ট্রেশন বট হিসেবে আটকানো (honeypot)', [], $request);
            $this->regLog('warning', 'আটকানো: বট সন্দেহ (honeypot)', $request);
            return back()->withInput()->withErrors(['captcha' => 'আবেদন জমা দেওয়া যায়নি। অনুগ্রহ করে আবার চেষ্টা করুন।']);
        }

        // Keep the photo across errors: browsers can't refill a file box, so a valid upload is saved
        // to a temporary folder and its path sent back with the form (photo_temp).
        $keptPhoto = null;
        $tmpPattern = '#^members/tmp/[A-Za-z0-9]{20,60}\.(jpe?g|png|webp)$#';
        if ($request->hasFile('photo') && $request->file('photo')->isValid()
            && str_starts_with((string) $request->file('photo')->getMimeType(), 'image/')
            && $request->file('photo')->getSize() <= 10 * 1024 * 1024) {
            try {
                $keptPhoto = \App\Services\ImageCompressor::store($request->file('photo'), 'members/tmp');
            } catch (\Throwable $e) {
                $keptPhoto = null;
            }
        } elseif (preg_match($tmpPattern, (string) $request->input('photo_temp'))
            && Storage::disk('public')->exists($request->input('photo_temp'))) {
            $keptPhoto = $request->input('photo_temp');
        }
        if ($request->hasFile('photo') && !$request->file('photo')->isValid()) {
            $this->regLog('error', 'ছবি আপলোড ব্যর্থ: ' . $request->file('photo')->getErrorMessage(), $request);
        } elseif (!$request->hasFile('photo') && !$keptPhoto && $request->server('CONTENT_LENGTH') > 0 && empty($request->all())) {
            $this->regLog('error', 'ফর্ম খালি পৌঁছেছে — সম্ভবত ছবি সার্ভারের post_max_size এর চেয়ে বড়', $request);
        }
        $request->merge(['photo_temp' => $keptPhoto]);
        $this->cleanOldTempPhotos();

        // Normalise phone: digits only, drop +88 / 88 country code
        $phoneDigits = preg_replace('/\D+/', '', (string) $request->input('phone'));
        if (str_starts_with($phoneDigits, '880')) {
            $phoneDigits = substr($phoneDigits, 2);
        }
        if (strlen($phoneDigits) === 10 && str_starts_with($phoneDigits, '1')) {
            $phoneDigits = '0' . $phoneDigits; // 1703305309 → 01703305309
        }
        $request->merge(['phone' => $phoneDigits]);

        // Same clean-up for the emergency number
        $emDigits = preg_replace('/\D+/', '', (string) $request->input('emergency_contact_phone'));
        if (str_starts_with($emDigits, '880')) {
            $emDigits = substr($emDigits, 2);
        }
        if (strlen($emDigits) === 10 && str_starts_with($emDigits, '1')) {
            $emDigits = '0' . $emDigits;
        }
        $request->merge(['emergency_contact_phone' => $emDigits]);

        // Profession: chosen button, or the typed text when "Other" is chosen
        $occ = $request->input('occupation_choice');
        if ($occ === 'অন্যান্য (Other)' && filled($request->input('occupation_other'))) {
            $occ = trim($request->input('occupation_other'));
        }
        $request->merge(['occupation' => $occ ?: null]);

        // 1. Verify Captcha
        $googleRecaptchaSecret = config('services.recaptcha.secret_key') ?? env('RECAPTCHA_SECRET_KEY');

        if ($googleRecaptchaSecret && $request->has('g-recaptcha-response')) {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            $verify = \Illuminate\Support\Facades\Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $googleRecaptchaSecret,
                'response' => $recaptchaResponse,
                'remoteip' => $request->ip(),
            ]);

            if (!($verify->json()['success'] ?? false)) {
                $this->regLog('warning', 'আটকানো: গুগল রিক্যাপচা ব্যর্থ', $request);
                return back()->withInput()->withErrors(['captcha' => 'গুগল রিক্যাপচা যাচাইকরণ ব্যর্থ হয়েছে। পুনরায় চেষ্টা করুন।']);
            }
        } else {
            // Built-in Math Captcha check
            $expected = session()->pull('reg_captcha_answer'); // one-time use
            if (!$expected || (int)$request->input('captcha') !== (int)$expected) {
                $this->regLog('warning', $expected ? 'আটকানো: নিরাপত্তা প্রশ্নের উত্তর ভুল' : 'আটকানো: নিরাপত্তা প্রশ্ন মেয়াদোত্তীর্ণ (পেজ অনেকক্ষণ খোলা ছিল / সেশন শেষ)', $request,
                    ['typed' => (string) $request->input('captcha')]);
                return back()->withInput()->withErrors(['captcha' => $expected
                    ? 'নিরাপত্তা প্রশ্নের উত্তর ভুল হয়েছে। অনুগ্রহ করে সঠিক যোগফল লিখুন।'
                    : 'পেজটি অনেকক্ষণ খোলা থাকায় নিরাপত্তা প্রশ্ন বদলে গেছে। নতুন প্রশ্নের উত্তর লিখে আবার জমা দিন।']);
            }
        }
        try {
        $validated = $request->validate([
            // 1. Personal Information
            'name_bn' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'father_husband_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'dob' => 'required|date|before:today|after:1920-01-01',
            'blood_group' => 'nullable|string|max:10',
            'tshirt_size' => 'required|in:XS,S,M,L,XL,XXL,XXXL',
            'gender' => 'required|in:male,female,other',
            'religion' => 'nullable|in:islam,hinduism,buddhism,christianity,other',
            'nid_passport' => 'nullable|string|max:50',
            'occupation' => 'nullable|string|max:255',

            // 2. Contact Details
            'present_address' => 'required|string',
            'permanent_address' => 'nullable|string',
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'email' => 'nullable|email|max:255',
            'emergency_contact_person' => 'required|string|max:255',
            'emergency_contact_phone' => ['required', 'regex:/^01[3-9]\d{8}$/', 'different:phone'],
            'emergency_contact_relation' => 'required|string|max:100',

            // 3. Health & Fitness Details
            'height' => 'nullable|string|max:50',
            'weight' => 'nullable|string|max:50',
            'fitness_experience' => 'nullable|string|max:255',
            'has_medical_issue' => 'nullable|in:0,1,yes,no',
            'medical_issue_details' => 'nullable|string|max:1000',

            // 4. Membership
            'shift' => 'nullable|in:morning,ladies,evening,night',
            'activities' => 'nullable|array',
            'activities.*' => 'in:running,morning_exercise,badminton,entertainment',

            // Photo & Consent
            'photo' => 'required_without:photo_temp|nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'terms_accepted' => 'required|accepted', // one checkbox covers guidelines + club rules
        ], [
            'phone.regex' => 'সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (যেমন: 01712345678)।',
            'dob.before' => 'জন্ম তারিখ সঠিক নয়।',
            'dob.after' => 'জন্ম তারিখ সঠিক নয়।',
            'terms_accepted.required' => 'নির্দেশনা ও নিয়মাবলীতে সম্মতি দিতে টিক চিহ্ন দিন।',
            'terms_accepted.accepted' => 'নির্দেশনা ও নিয়মাবলীতে সম্মতি দিতে টিক চিহ্ন দিন।',
            'tshirt_size.required' => 'টি-শার্ট সাইজ নির্বাচন করুন।',
            'emergency_contact_person.required' => 'জরুরী যোগাযোগের ব্যক্তির নাম দিন।',
            'emergency_contact_relation.required' => 'জরুরী ব্যক্তির সাথে সম্পর্ক লিখুন।',
            'emergency_contact_phone.required' => 'জরুরী যোগাযোগের মোবাইল নম্বর দিন।',
            'emergency_contact_phone.regex' => 'জরুরী যোগাযোগের সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন।',
            'emergency_contact_phone.different' => 'জরুরী নম্বরটি আপনার নিজের নম্বর থেকে আলাদা হতে হবে।',
            'gender.required' => 'লিঙ্গ নির্বাচন করুন (পুরুষ / মহিলা)।',
            'photo.required_without' => 'আপনার একটি ছবি দিন (ক্যামেরা বা গ্যালারি থেকে)।',
            'photo.image' => 'ছবির ফাইল দিন (JPG / PNG)।',
            'photo.mimes' => 'ছবি JPG, PNG বা WEBP হতে হবে।',
            'photo.max' => 'ছবিটি অনেক বড় — ১০ MB এর ছোট ছবি দিন।',
            'name_bn.required' => 'বাংলায় পূর্ণ নাম লিখুন।',
            'name_en.required' => 'ইংরেজিতে পূর্ণ নাম লিখুন।',
            'dob.required' => 'জন্ম তারিখ দিন।',
            'dob.date' => 'জন্ম তারিখ সঠিক নয়।',
            'present_address.required' => 'বর্তমান ঠিকানা লিখুন।',
            'phone.required' => 'মোবাইল নম্বর দিন।',
            'email.email' => 'সঠিক ই-মেইল দিন, অথবা ঘরটি খালি রাখুন।',
            'tshirt_size.in' => 'টি-শার্ট সাইজ নির্বাচন করুন।',
            'gender.in' => 'লিঙ্গ নির্বাচন করুন (পুরুষ / মহিলা)।',
            'shift.in' => 'সঠিক শিফট নির্বাচন করুন।',
            'activities.*.in' => 'সঠিক কার্যক্রম নির্বাচন করুন।',
        ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->regLog('warning', 'ফর্মে ভুল: ' . implode(', ', array_keys($e->errors())), $request,
                ['errors' => collect($e->errors())->map(fn ($m) => $m[0])->all()]);
            throw $e;
        }

        // Uniqueness Check
        // Rule 1: one mobile number = one member (it is the login ID)
        $phoneTaken = Member::where('phone', $validated['phone'])->first();
        if ($phoneTaken) {
            $this->regLog('info', 'আটকানো: মোবাইল নম্বর আগেই নিবন্ধিত (' . $phoneTaken->form_id . ')', $request);
            return back()->withInput()->withErrors([
                'phone' => "এই মোবাইল নম্বর দিয়ে ইতোমধ্যে একটি আবেদন (ফর্ম আইডি: {$phoneTaken->form_id}) নিবন্ধিত রয়েছে। 'স্ট্যাটাস যাচাই' পেজে স্ট্যাটাস দেখুন অথবা লগইন করুন।",
            ]);
        }

        // Rule 2: same name + same date of birth = same person (spaces / capital letters ignored)
        $normalize = fn ($v) => mb_strtolower(preg_replace('/\s+/u', ' ', trim((string) $v)));
        $nameBn = $normalize($validated['name_bn']);
        $nameEn = $normalize($validated['name_en']);
        $sameDob = Member::whereDate('dob', $validated['dob'])->get(['form_id', 'name_bn', 'name_en']);
        foreach ($sameDob as $m) {
            if ($normalize($m->name_bn) === $nameBn || $normalize($m->name_en) === $nameEn) {
                $this->regLog('info', 'আটকানো: একই নাম ও জন্ম তারিখ আগেই নিবন্ধিত (' . $m->form_id . ')', $request);
                return back()->withInput()->withErrors([
                    'name_en' => "এই নাম ও জন্ম তারিখ দিয়ে ইতোমধ্যে একটি আবেদন (ফর্ম আইডি: {$m->form_id}) নিবন্ধিত রয়েছে। একই ব্যক্তি দুইবার আবেদন করতে পারবেন না।",
                ]);
            }
        }

        // Rule 3: email (if given) must not belong to another account
        if (!empty($validated['email']) && User::where('email', $validated['email'])->exists()) {
            $this->regLog('info', 'আটকানো: ই-মেইল আগেই অন্য অ্যাকাউন্টে আছে', $request);
            return back()->withInput()->withErrors([
                'email' => 'এই ই-মেইল দিয়ে ইতোমধ্যে একটি অ্যাকাউন্ট আছে। অন্য ই-মেইল দিন অথবা ঘরটি খালি রাখুন।',
            ]);
        }

        $hasMedical = ($request->input('has_medical_issue') == '1' || $request->input('has_medical_issue') == 'yes');

        // Login account for the member (initial password = phone number; activated upon verification)
        $userEmail = $validated['email'] ?? ($validated['phone'] . '@cfclub.local');
        $rawPassword = $validated['phone'];

        // An account left behind by an earlier attempt that failed half-way (member account, no application) is reused
        $existingUser = User::where('email', $userEmail)->orWhere('phone', $validated['phone'])->get();
        $orphan = $existingUser->count() === 1 && $existingUser->first()->role === 'member'
            && !Member::where('user_id', $existingUser->first()->id)->exists() ? $existingUser->first() : null;
        if ($existingUser->isNotEmpty() && !$orphan) {
            $this->regLog('info', 'আটকানো: এই মোবাইল/ই-মেইলে আগেই অ্যাকাউন্ট আছে', $request);
            return back()->withInput()->withErrors([
                'phone' => 'এই মোবাইল নম্বর দিয়ে ইতোমধ্যে একটি অ্যাকাউন্ট আছে। অনুগ্রহ করে লগইন করুন অথবা অফিসে যোগাযোগ করুন।',
            ]);
        }

        // Photo: final file name now, file moved only after the application is saved
        $photoPath = null;
        $uploadedNow = false;
        if ($keptPhoto && Storage::disk('public')->exists($keptPhoto)) {
            $photoPath = 'members/photos/' . basename($keptPhoto);
        } elseif ($request->hasFile('photo')) {
            $photoPath = \App\Services\ImageCompressor::store($request->file('photo'), 'members/photos');
            $uploadedNow = true;
        }

        try {
            $member = \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $orphan, $userEmail, $rawPassword, $hasMedical, $photoPath) {
                $user = $orphan ?: User::create([
                    'name' => $validated['name_en'],
                    'email' => $userEmail,
                    'phone' => $validated['phone'],
                    'role' => 'member',
                    'is_active' => false, // Activated when verified
                    'password' => Hash::make($rawPassword),
                ]);
                if ($orphan) {
                    $user->forceFill(['name' => $validated['name_en'], 'email' => $userEmail, 'is_active' => false, 'password' => Hash::make($rawPassword)])->save();
                }
                Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);
                $user->syncRoles(['member']);

                $member = Member::create([
                    'user_id' => $user->id,
                    'form_id' => 'TMP-' . \Illuminate\Support\Str::random(16), // real ID set below from the row number
                    'name_bn' => $validated['name_bn'],
                    'name_en' => $validated['name_en'],
                    'father_husband_name' => $validated['father_husband_name'] ?? null,
                    'mother_name' => $validated['mother_name'] ?? null,
                    'dob' => $validated['dob'] ?? null,
                    'blood_group' => $validated['blood_group'] ?? null,
                    'tshirt_size' => $validated['tshirt_size'],
                    'gender' => $validated['gender'],
                    'religion' => $validated['religion'] ?? null,
                    'nid_passport' => $validated['nid_passport'] ?? null,
                    'occupation' => $validated['occupation'] ?? null,
                    'present_address' => $validated['present_address'],
                    'permanent_address' => $validated['permanent_address'] ?? null,
                    'phone' => $validated['phone'],
                    'email' => $validated['email'] ?? null,
                    'emergency_contact_person' => $validated['emergency_contact_person'] ?? null,
                    'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
                    'emergency_contact_relation' => $validated['emergency_contact_relation'] ?? null,
                    'height' => $validated['height'] ?? null,
                    'weight' => $validated['weight'] ?? null,
                    'fitness_experience' => $validated['fitness_experience'] ?? null,
                    'has_medical_issue' => $hasMedical,
                    'medical_issue_details' => $hasMedical ? ($validated['medical_issue_details'] ?? null) : null,
                    'membership_type' => 'Permanent Membership',
                    'shift' => $validated['shift'] ?? 'morning',
                    'activities' => array_values($validated['activities'] ?? []) ?: null,
                    'membership_fee' => (float) setting('membership_fee', 0), // 0 = free registration
                    'paid_amount' => 0.00, // Admin will verify and approve
                    'paid_amount_words' => null,
                    'status' => 'pending',
                    'photo_path' => $photoPath,
                    'terms_accepted' => true,
                    'rules_agreed' => true,
                ]);

                // Form ID from the row number: unique even when two people submit at the same moment
                $formId = 'CFC-' . date('Y') . '-' . str_pad($member->id + 1000, 4, '0', STR_PAD_LEFT);
                while (Member::where('form_id', $formId)->exists()) {
                    $formId = 'CFC-' . date('Y') . '-' . str_pad((int) substr($formId, -4) + 1, 4, '0', STR_PAD_LEFT);
                }
                $member->forceFill(['form_id' => $formId])->save();

                return $member;
            });
        } catch (\Throwable $e) {
            report($e);
            if ($uploadedNow && $photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $this->regLog('error', 'সংরক্ষণে সমস্যা: ' . mb_substr($e->getMessage(), 0, 300), $request);
            return back()->withInput()->withErrors([
                'captcha' => 'দুঃখিত, সার্ভারে সমস্যার কারণে আবেদনটি সংরক্ষণ করা যায়নি। আপনার তথ্য ও ছবি রাখা আছে — একটু পরে আবার "জমা দিন" চাপুন।',
            ]);
        }

        // Saved: now move the kept photo into place
        if ($keptPhoto && $photoPath && !$uploadedNow) {
            try {
                Storage::disk('public')->move($keptPhoto, $photoPath);
            } catch (\Throwable $e) {
                report($e);
            }
        }
        @chmod(storage_path('app/public/' . $photoPath), 0644);

        $this->regLog('info', 'সফল: আবেদন জমা হয়েছে ' . $member->form_id, $request, ['member' => $member->form_id]);

        $this->rememberOwnForm($member->form_id);

        // Automatic thank-you SMS (Admin → SMS; skipped if gateway is off)
        app(\App\Services\SmsService::class)->sendWelcome($member);

        return redirect()->route('registration.success', ['form_id' => $member->form_id]);
    }

    /**
     * Remember in this browser session which applications the visitor proved are theirs.
     */
    protected function rememberOwnForm(string $formId): void
    {
        $own = session('own_form_ids', []);
        $own[] = $formId;
        session(['own_form_ids' => array_values(array_unique($own))]);
    }

    /**
     * Staff, the member's own login, or a visitor who proved ownership in this session.
     */
    protected function canViewFull(Member $member): bool
    {
        $user = auth()->user();
        if ($user) {
            if ($user->isAdmin() || $user->isSuperAdmin() || $user->hasRole('verifier')) {
                return true;
            }
            if ($member->user_id && $member->user_id === $user->id) {
                return true;
            }
        }

        return in_array($member->form_id, session('own_form_ids', []), true);
    }

    /**
     * Send a visitor to the status page to prove it's their application (date of birth).
     */
    protected function askToVerify(string $formId)
    {
        session()->flash('verify_notice', 'গোপনীয়তার জন্য আবেদন ফরম দেখতে আপনার জন্ম তারিখ দিয়ে যাচাই করুন।');
        session()->flash('_old_input', ['query' => $formId]);

        return redirect()->route('status.check');
    }

    /**
     * Registration Success confirmation page.
     */
    public function success($form_id)
    {
        $member = Member::where('form_id', $form_id)->firstOrFail();
        if (!$this->canViewFull($member)) {
            return $this->askToVerify($member->form_id);
        }

        return view('public.success', compact('member'));
    }

    /**
     * Check application status: form ID or mobile number + date of birth.
     */
    public function status(Request $request)
    {
        $member = null;
        $searched = false;

        if ($request->isMethod('post')) {
            $request->validate([
                'query' => 'required|string|max:50',
                'dob' => 'required|date',
            ], [
                'dob.required' => 'জন্ম তারিখ দিন।',
            ]);

            $searched = true;
            $query = search_term($request->input('query'));
            $phone = preg_replace('/\D+/', '', $query);
            // Only the number part of the ID is enough: "1030" finds CFC-PERM-1030 / CFC-2026-1030
            $idTail = (ctype_digit($query) && strlen($query) >= 3 && strlen($query) <= 6) ? $query : null;

            $member = Member::whereDate('dob', $request->input('dob'))
                ->where(function ($q) use ($query, $phone, $idTail) {
                    $q->where('form_id', $query)->orWhere('member_id', $query);
                    if ($idTail) {
                        $q->orWhere('member_id', 'like', '%-' . $idTail)->orWhere('form_id', 'like', '%-' . $idTail);
                    }
                    if (strlen($phone) >= 11) {
                        $q->orWhere('phone', substr($phone, -11));
                    }
                })
                ->first();

            if ($member) {
                $this->rememberOwnForm($member->form_id);
            }
        }

        return view('public.status', compact('member', 'searched'));
    }

    /**
     * Printable Official Application Form (owner or staff only).
     */
    public function printForm($form_id)
    {
        $member = Member::where('form_id', $form_id)->firstOrFail();
        if (!$this->canViewFull($member)) {
            return $this->askToVerify($member->form_id);
        }

        return view('public.print_form', compact('member'));
    }

    /**
     * Digital ID Card. Owner / staff see the card; anyone else (e.g. scanning the QR)
     * sees only a short verification: name, member ID and status.
     */
    public function idCard($id)
    {
        $member = Member::where('member_id', $id)
            ->orWhere('form_id', $id)
            ->firstOrFail();

        if (!$this->canViewFull($member)) {
            return view('public.verify', compact('member'));
        }

        return view('public.id_card', compact('member'));
    }

    /** Delete temporary registration photos older than a day (forms that were never completed). */
    protected function cleanOldTempPhotos(): void
    {
        try {
            $disk = Storage::disk('public');
            foreach ($disk->files('members/tmp') as $f) {
                if ($disk->lastModified($f) < now()->subDay()->getTimestamp()) {
                    $disk->delete($f);
                }
            }
        } catch (\Throwable $e) {
            // never block a registration because of cleanup
        }
    }

    /**
     * One line per registration attempt in storage/logs/registration-*.log (Admin → লগ).
     * Records name and phone so the office can call the person back; never the full form.
     */
    protected function regLog(string $level, string $event, Request $request, array $extra = []): void
    {
        try {
            \Illuminate\Support\Facades\Log::channel('registration')->{$level}($event, array_filter([
                'name' => $request->input('name_bn') ?: $request->input('name_en'),
                'phone' => $request->input('phone'),
                'ip' => $request->ip(),
                'agent' => mb_substr((string) $request->userAgent(), 0, 200),
            ] + $extra, fn ($v) => $v !== null && $v !== '' && $v !== []));
        } catch (\Throwable $e) {
            // logging must never stop a registration
        }
    }
}
