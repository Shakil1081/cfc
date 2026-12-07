<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ComplaintController extends Controller
{
    /**
     * Show complaint and feedback form
     */
    public function index()
    {
        // Generate random math challenge for spam prevention
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        Session::put('captcha_answer', $num1 + $num2);

        return view('public.complaints.index', [
            'num1' => $num1,
            'num2' => $num2,
            'googleRecaptchaKey' => config('services.recaptcha.site_key') ?? env('RECAPTCHA_SITE_KEY'),
        ]);
    }

    /**
     * AJAX Member Lookup by Member ID or Phone
     */
    public function memberLookup(Request $request)
    {
        $query = trim($request->input('query'));
        if (empty($query)) {
            return response()->json(['found' => false]);
        }

        $member = Member::where('member_id', $query)
            ->orWhere('phone', $query)
            ->orWhere('form_id', $query)
            ->first();

        if ($member) {
            return response()->json([
                'found' => true,
                'member' => [
                    'name_bn' => $member->name_bn,
                    'name_en' => $member->name_en,
                    'member_id' => $member->member_id ?? $member->form_id,
                    'phone' => $member->phone ? substr($member->phone, 0, 3) . '*****' . substr($member->phone, -3) : null,
                    'shift' => $member->shift_label,
                    'status' => $member->status_label,
                ],
            ]);
        }

        return response()->json(['found' => false]);
    }

    /**
     * Store new complaint
     */
    public function store(Request $request)
    {
        // 1. Verify Captcha
        $googleRecaptchaSecret = config('services.recaptcha.secret_key') ?? env('RECAPTCHA_SECRET_KEY');

        if ($googleRecaptchaSecret && $request->has('g-recaptcha-response')) {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            $verify = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $googleRecaptchaSecret,
                'response' => $recaptchaResponse,
                'remoteip' => $request->ip(),
            ]);

            if (!($verify->json()['success'] ?? false)) {
                return back()->withInput()->withErrors(['captcha' => 'গুগল রিক্যাপচা যাচাইকরণ ব্যর্থ হয়েছে। পুনরায় চেষ্টা করুন।']);
            }
        } else {
            // Built-in Math Captcha check
            $expected = Session::get('captcha_answer');
            if (!$expected || (int)$request->input('captcha') !== (int)$expected) {
                return back()->withInput()->withErrors(['captcha' => 'নিরাপত্তা প্রশ্নের উত্তর ভুল হয়েছে। অনুগ্রহ করে সঠিক যোগফল লিখুন।']);
            }
        }

        // 2. Validation
        $validated = $request->validate([
            'member_id' => 'nullable|string|max:50',
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:191',
            'category' => 'required|string|in:equipment,environment,shift_timing,conduct,suggestion,general',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3072',
        ], [
            'name.required' => 'আপনার নাম প্রদান করুন।',
            'phone.required' => 'মোবাইল নম্বর আবশ্যক।',
            'subject.required' => 'অভিযোগ বা মতামতের বিষয় লিখুন।',
            'message.required' => 'বিস্তারিত বার্তা লিখুন।',
            'attachment.max' => 'সংযুক্ত ফাইলের সাইজ ৩ মেগাবাইট (3MB)-এর কম হতে হবে।',
        ]);

        // 3. Handle File Upload if provided
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('complaints', 'public');
        }

        // 4. Generate Unique Tracking ID (e.g. CFC-COMP-2026-1001)
        $year = date('Y');
        $count = Complaint::whereYear('created_at', $year)->count() + 1;
        $trackingNo = 'CFC-COMP-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        // Ensure uniqueness
        while (Complaint::where('tracking_no', $trackingNo)->exists()) {
            $count++;
            $trackingNo = 'CFC-COMP-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        }

        // 5. Create Record
        $complaint = Complaint::create([
            'tracking_no' => $trackingNo,
            'member_id' => $validated['member_id'] ?? null,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'attachment_path' => $attachmentPath,
            'status' => 'pending',
        ]);

        // Clear captcha session
        Session::forget('captcha_answer');

        return redirect()->route('complaints.track', ['tracking_no' => $complaint->tracking_no])
            ->with('success', "আপনার অভিযোগটি সফলভাবে গৃহীত হয়েছে! আপনার ট্র্যাকিং আইডি: {$complaint->tracking_no}");
    }

    /**
     * Track Complaint by Tracking No or Phone
     */
    public function track(Request $request)
    {
        $trackingNo = trim($request->input('tracking_no', $request->query('tracking_no', '')));
        $complaints = collect();
        $searched = false;

        if (!empty($trackingNo)) {
            $searched = true;
            $complaints = Complaint::where('tracking_no', $trackingNo)
                ->orWhere('phone', $trackingNo)
                ->orWhere('member_id', $trackingNo)
                ->latest()
                ->get();
        }

        return view('public.complaints.track', [
            'trackingNo' => $trackingNo,
            'complaints' => $complaints,
            'searched' => $searched,
        ]);
    }
}
