<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use App\Models\CommitteeApplication;
use App\Models\CommitteeMember;
use App\Models\Member;
use Illuminate\Http\Request;

class AdminCommitteeController extends Controller
{
    /**
     * List all committees.
     */
    public function index()
    {
        $committees = Committee::withCount('members')
            ->orderBy('is_active', 'desc')
            ->latest('created_at')
            ->paginate(15);

        return view('admin.committees.index', compact('committees'));
    }

    /**
     * Store new committee.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_bn' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'committee_type' => 'required|in:executive,sub_committee,advisory,organizing',
            'session_year' => 'required|string|max:50',
            'term_start' => 'nullable|date',
            'term_end' => 'nullable|date',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;

        $committee = Committee::create($validated);

        return redirect()->route('admin.committees.show', $committee->id)
            ->with('success', 'নতুন কমিটি সফলভাবে তৈরি করা হয়েছে! এখন সদস্যদের পদবী অনুযায়ী যুক্ত করুন।');
    }

    /**
     * Show committee details & manage its members.
     */
    public function show($id)
    {
        $committee = Committee::with(['members.member'])->findOrFail($id);
        
        // Fetch all verified & existing members not already in this committee
        $existingMemberIds = $committee->members->pluck('member_id')->toArray();
        $availableMembers = Member::whereNotIn('id', $existingMemberIds)
            ->orderBy('name_bn', 'asc')
            ->get();

        return view('admin.committees.show', compact('committee', 'availableMembers'));
    }

    /**
     * Assign existing member to committee.
     */
    public function addMember(Request $request, $id)
    {
        $committee = Committee::findOrFail($id);

        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'designation_bn' => 'required|string|max:255',
            'designation_en' => 'nullable|string|max:255',
            'rank_order' => 'nullable|integer',
            'remarks' => 'nullable|string|max:255',
        ], [
            'member_id.required' => 'তালিকা থেকে একজন সদস্য নির্বাচন করুন।',
        ]);

        if (empty($validated['designation_en']) && preg_match('/\(([^)]+)\)/u', $validated['designation_bn'], $m)) {
            $validated['designation_en'] = trim($m[1]);
        }
        $validated['rank_order'] = $validated['rank_order']
            ?? ((int) CommitteeMember::where('committee_id', $committee->id)->max('rank_order') + 1);

        CommitteeMember::updateOrCreate(
            [
                'committee_id' => $committee->id,
                'member_id' => $validated['member_id'],
            ],
            [
                'designation_bn' => $validated['designation_bn'],
                'designation_en' => $validated['designation_en'] ?? null,
                'rank_order' => $validated['rank_order'],
                'status' => 'active',
                'remarks' => $validated['remarks'] ?? null,
            ]
        );

        return redirect()->route('admin.committees.show', $committee->id)
            ->with('success', 'সদস্যকে সফলভাবে কমিটিতে যুক্ত করা হয়েছে!');
    }

    /**
     * Remove member from committee.
     */
    public function removeMember($committee_id, $member_id)
    {
        $committeeMember = CommitteeMember::where('committee_id', $committee_id)
            ->where('member_id', $member_id)
            ->firstOrFail();

        $committeeMember->delete();

        return redirect()->route('admin.committees.show', $committee_id)
            ->with('success', 'সদস্যকে কমিটি থেকে অপসারণ করা হয়েছে।');
    }

    /**
     * Update committee details.
     */
    public function update(Request $request, $id)
    {
        $committee = Committee::findOrFail($id);

        $validated = $request->validate([
            'name_bn' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'committee_type' => 'required|in:executive,sub_committee,advisory,organizing',
            'session_year' => 'required|string|max:50',
            'term_start' => 'nullable|date',
            'term_end' => 'nullable|date',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $committee->update($validated);

        return redirect()->route('admin.committees.show', $committee->id)
            ->with('success', 'কমিটির বিবরণ সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Delete a committee.
     */
    public function destroy($id)
    {
        $committee = Committee::findOrFail($id);
        $committee->delete();

        return redirect()->route('admin.committees.index')
            ->with('success', 'কমিটি সফলভাবে মুছে ফেলা হয়েছে।');
    }

    /**
     * View all submitted committee applications.
     */
    public function applications()
    {
        $applications = CommitteeApplication::with(['committee', 'member'])
            ->latest('created_at')
            ->paginate(20);

        return view('admin.committees.applications', compact('applications'));
    }

    /**
     * Approve a committee application.
     */
    public function approveApplication(Request $request, $id)
    {
        $app = CommitteeApplication::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,pending',
            'designation_bn' => 'nullable|string|max:255',
            'rank_order' => 'nullable|integer',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $app->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        // If approved and member + committee exist, add to committee_members
        if ($validated['status'] === 'approved' && $app->committee_id && $app->member_id) {
            CommitteeMember::updateOrCreate(
                [
                    'committee_id' => $app->committee_id,
                    'member_id' => $app->member_id,
                ],
                [
                    'designation_bn' => $validated['designation_bn'] ?? $app->preferred_designation,
                    'rank_order' => $validated['rank_order'] ?? 10,
                    'status' => 'active',
                ]
            );
        }

        return redirect()->route('admin.committee.applications')
            ->with('success', 'আবেদনের স্ট্যাটাস সফলভাবে আপডেট করা হয়েছে!');
    }

    /** Open / close the public committee application form. */
    public function toggleApplications()
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন কমিটি আবেদন চালু/বন্ধ করতে পারেন।');
        $open = !\App\Models\Committee::applicationsOpen();
        \App\Models\Setting::set('committee_apply_open', $open ? '1' : '0', 'general');

        return back()->with('success', $open
            ? 'কমিটি আবেদন ফর্ম চালু করা হয়েছে — সদস্যরা এখন আবেদন করতে পারবেন।'
            : 'কমিটি আবেদন ফর্ম বন্ধ করা হয়েছে — নতুন আবেদন নেওয়া হবে না।');
    }
}
