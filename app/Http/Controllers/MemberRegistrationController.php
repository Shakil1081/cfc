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
            \Illuminate\Support\Facades\Log::info('Registration blocked by honeypot', ['ip' => $request->ip()]);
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
                return back()->withInput()->withErrors(['captcha' => 'গুগল রিক্যাপচা যাচাইকরণ ব্যর্থ হয়েছে। পুনরায় চেষ্টা করুন।']);
            }
        } else {
            // Built-in Math Captcha check
            $expected = session()->pull('reg_captcha_answer'); // one-time use
            if (!$expected || (int)$request->input('captcha') !== (int)$expected) {
                return back()->withInput()->withErrors(['captcha' => 'নিরাপত্তা প্রশ্নের উত্তর ভুল হয়েছে। অনুগ্রহ করে সঠিক যোগফল লিখুন।']);
            }
        }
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
        ]);

        // Uniqueness Check
        // Rule 1: one mobile number = one member (it is the login ID)
        $phoneTaken = Member::where('phone', $validated['phone'])->first();
        if ($phoneTaken) {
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
                return back()->withInput()->withErrors([
                    'name_en' => "এই নাম ও জন্ম তারিখ দিয়ে ইতোমধ্যে একটি আবেদন (ফর্ম আইডি: {$m->form_id}) নিবন্ধিত রয়েছে। একই ব্যক্তি দুইবার আবেদন করতে পারবেন না।",
                ]);
            }
        }

        // Rule 3: email (if given) must not belong to another account
        if (!empty($validated['email']) && User::where('email', $validated['email'])->exists()) {
            return back()->withInput()->withErrors([
                'email' => 'এই ই-মেইল দিয়ে ইতোমধ্যে একটি অ্যাকাউন্ট আছে। অন্য ই-মেইল দিন অথবা ঘরটি খালি রাখুন।',
            ]);
        }

        // Generate Sequential Unique Form ID: CFC-2026-XXXX
        $year = date('Y');
        $lastMember = Member::latest('id')->first();
        $nextNum = $lastMember ? ($lastMember->id + 1001) : 1001;
        $formId = "CFC-{$year}-" . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        // Process Photo Upload
        $photoPath = null;
        if ($keptPhoto && Storage::disk('public')->exists($keptPhoto)) {
            // Move the kept (already compressed) photo from the temporary folder
            $photoPath = 'members/photos/' . basename($keptPhoto);
            Storage::disk('public')->move($keptPhoto, $photoPath);
        } elseif ($request->hasFile('photo')) {
            $photoPath = \App\Services\ImageCompressor::store($request->file('photo'), 'members/photos');
            @chmod(storage_path('app/public/' . $photoPath), 0644);
            @chmod(storage_path('app/public/members/photos'), 0755);
            @chmod(storage_path('app/public/members'), 0755);
            @chmod(storage_path('app/public'), 0755);
        }

        $hasMedical = ($request->input('has_medical_issue') == '1' || $request->input('has_medical_issue') == 'yes');

        // Create or Link User Account for Member Login (Initial password set to phone number; activated upon verification)
        $userEmail = $validated['email'] ?? ($validated['phone'] . '@cfclub.local');
        $rawPassword = $validated['phone']; // Default password is phone number
        
        if (User::where('email', $userEmail)->orWhere('phone', $validated['phone'])->exists()) {
            return back()->withInput()->withErrors([
                'phone' => 'এই মোবাইল নম্বর দিয়ে ইতোমধ্যে একটি অ্যাকাউন্ট আছে। অনুগ্রহ করে লগইন করুন অথবা অফিসে যোগাযোগ করুন।',
            ]);
        }

        $user = null;
        if (!$user) {
            $user = User::create([
                'name' => $validated['name_en'],
                'email' => $userEmail,
                'phone' => $validated['phone'],
                'role' => 'member',
                'is_active' => false, // Activated when verified
                'password' => Hash::make($rawPassword),
            ]);

            // Ensure Spatie Role exists and assign
            Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);
            $user->syncRoles(['member']);
        }

        // Create Member Record
        $member = Member::create([
            'user_id' => $user->id,
            'form_id' => $formId,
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
            $query = trim($request->input('query'));
            $phone = preg_replace('/\D+/', '', $query);

            $member = Member::whereDate('dob', $request->input('dob'))
                ->where(function ($q) use ($query, $phone) {
                    $q->where('form_id', $query)->orWhere('member_id', $query);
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
}
