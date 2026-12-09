<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminComplaintController extends Controller
{
    /**
     * List all complaints with filtering
     */
    public function index(Request $request)
    {
        $query = Complaint::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = search_term($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('tracking_no', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $complaints = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => Complaint::count(),
            'pending' => Complaint::where('status', 'pending')->count(),
            'in_progress' => Complaint::where('status', 'in_progress')->count(),
            'resolved' => Complaint::where('status', 'resolved')->count(),
        ];

        return view('admin.complaints.index', compact('complaints', 'stats'));
    }

    /**
     * Show complaint details
     */
    public function show($id)
    {
        $complaint = Complaint::findOrFail($id);
        return view('admin.complaints.show', compact('complaint'));
    }

    /**
     * Update complaint status & admin response notes
     */
    public function updateStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,resolved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $complaint->status = $validated['status'];
        $complaint->admin_notes = $validated['admin_notes'];

        if ($validated['status'] === 'resolved' && !$complaint->resolved_at) {
            $complaint->resolved_by = auth()->user()->name;
            $complaint->resolved_at = now();
        }

        $complaint->save();

        return redirect()->route('admin.complaints.show', $complaint->id)
            ->with('success', 'অভিযোগের স্ট্যাটাস ও সমাধান নোট সফলভাবে সংরক্ষিত হয়েছে।');
    }

    /**
     * Delete complaint
     */
    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);

        if ($complaint->attachment_path && Storage::disk('public')->exists($complaint->attachment_path)) {
            Storage::disk('public')->delete($complaint->attachment_path);
        }

        $complaint->delete();

        return redirect()->route('admin.complaints.index')
            ->with('success', 'অভিযোগ রেকর্ডটি সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
