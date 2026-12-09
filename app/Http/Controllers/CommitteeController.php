<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use App\Models\CommitteeApplication;
use App\Models\Member;
use Illuminate\Http\Request;

class CommitteeController extends Controller
{
    /**
     * Display Public Committees & Member Roster.
     */
    public function index()
    {
        $activeCommittees = Committee::with(['members.member'])
            ->where('is_active', true)
            ->latest('term_start')
            ->get();

        $pastCommittees = Committee::with(['members.member'])
            ->where('is_active', false)
            ->latest('term_start')
            ->get();

        return view('public.committees.index', compact('activeCommittees', 'pastCommittees'));
    }

    /**
     * Separate Public Committee Application Form (Strictly for Registered Members).
     */
    public function createApplication(Request $request)
    {
        if (!Committee::applicationsOpen()) {
            return response()->view('public.committees.closed', [], 200);
        }
        $committees = Committee::where('is_active', true)->get();
        $prefilledMember = null;

        // Auto pre-fill if logged in as a member
        if (auth()->check()) {
            $user = auth()->user();
            $prefilledMember = $user->member ?? Member::where('email', $user->email)->orWhere('phone', $user->phone)->first();
        }

        return view('public.committees.apply', compact('committees', 'prefilledMember'));
    }

    /**
     * Lookup existing member via Phone or Member ID.
     */
    public function lookupMember(Request $request)
    {
        $query = trim($request->input('query', ''));
        if (empty($query)) {
            return response()->json(['found' => false, 'message' => 'অনুগ্রহ করে মেম্বার আইডি বা মোবাইল নম্বর লিখুন।']);
        }

        $member = Member::where('member_id', $query)
            ->orWhere('form_id', $query)
            ->orWhere('phone', $query)
            ->first();

        if (!$member) {
            return response()->json([
                'found' => false,
                'message' => 'কোনো নিবন্ধিত সদস্য পাওয়া যায়নি! কমিটিতে আবেদনের পূর্বে অনুগ্রহ করে ক্লাবের সদস্যপদ ফরম পূরণ করুন।',
            ]);
        }

        return response()->json([
            'found' => true,
            'member' => [
                'id' => $member->id,
                'form_id' => $member->form_id,
                'member_id' => $member->member_id ?? $member->form_id,
                'name_bn' => $member->name_bn,
                'name_en' => $member->name_en,
                'phone' => $member->phone ? substr($member->phone, 0, 3) . '*****' . substr($member->phone, -3) : null,
                'status_badge' => $member->status_badge,
                'photo_url' => $member->photo_path ? asset('storage/' . $member->photo_path) : null,
            ],
        ]);
    }

    /**
     * Store Committee Application (Validates that member is strictly registered).
     */
    public function storeApplication(Request $request)
    {
        if (!Committee::applicationsOpen()) {
            return response()->view('public.committees.closed', [], 200);
        }
        $validated = $request->validate([
            'committee_id' => 'required|exists:committees,id',
            'member_identifier' => 'required|string', // Member ID, Form ID or Phone
            'preferred_designation' => 'required|string|max:255',
            'experience_plan' => 'required|string|max:2000',
        ]);

        $identifier = trim($validated['member_identifier']);

        // Check strictly that applicant is an existing registered member
        $member = Member::where('member_id', $identifier)
            ->orWhere('form_id', $identifier)
            ->orWhere('phone', $identifier)
            ->first();

        if (!$member) {
            return back()->withErrors([
                'member_identifier' => '❌ আপনি এখনও ক্লাবের নিবন্ধিত সদস্য নন! কমিটিতে যুক্ত হতে হলে প্রথমে সাধারণ সদস্যপদ নিবন্ধন সম্পন্ন করতে হবে।',
            ])->withInput();
        }

        // Generate Application No: CFC-COMM-2026-XXXX
        $year = date('Y');
        $lastApp = CommitteeApplication::latest('id')->first();
        $nextNum = $lastApp ? ($lastApp->id + 1001) : 1001;
        $appNo = "CFC-COMM-{$year}-" . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        $application = CommitteeApplication::create([
            'application_no' => $appNo,
            'committee_id' => $validated['committee_id'],
            'member_id' => $member->id,
            'member_id_input' => $member->member_id ?? $member->form_id,
            'name_bn' => $member->name_bn,
            'name_en' => $member->name_en,
            'phone' => $member->phone ? substr($member->phone, 0, 3) . '*****' . substr($member->phone, -3) : null,
            'preferred_designation' => $validated['preferred_designation'],
            'experience_plan' => $validated['experience_plan'],
            'status' => 'pending',
        ]);

        return redirect()->route('committee.apply.success', ['app_no' => $application->application_no]);
    }

    /**
     * Committee Application Success Page.
     */
    public function applicationSuccess($app_no)
    {
        $application = CommitteeApplication::with(['committee', 'member'])
            ->where('application_no', $app_no)
            ->firstOrFail();

        return view('public.committees.success', compact('application'));
    }
}
