<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MemberDashboardController extends Controller
{
    /**
     * Member General Dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Find linked member record
        $member = $user->member ?? Member::where('email', $user->email)
            ->orWhere('phone', $user->phone)
            ->first();

        if (!$member) {
            return redirect()->route('register')
                ->with('info', 'আপনার কোনো সদস্যপদ আবেদন পাওয়া যায়নি। অনুগ্রহ করে আবেদন ফরম পূরণ করুন।');
        }

        return view('member.dashboard', compact('user', 'member'));
    }

    /**
     * Member Edit Profile View.
     */
    public function profile()
    {
        $user = Auth::user();
        $member = $user->member ?? Member::where('email', $user->email)->orWhere('phone', $user->phone)->firstOrFail();

        return view('member.profile', compact('user', 'member'));
    }

    /**
     * Update Member Profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $member = $user->member ?? Member::where('email', $user->email)->orWhere('phone', $user->phone)->firstOrFail();

        $validated = $request->validate([
            'name_bn' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'father_husband_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'blood_group' => 'nullable|string|max:10',
            'occupation' => 'nullable|string|max:255',
            'present_address' => 'required|string',
            'permanent_address' => 'nullable|string',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'emergency_contact_person' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relation' => 'nullable|string|max:100',
            'height' => 'nullable|string|max:50',
            'weight' => 'nullable|string|max:50',
            'fitness_experience' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->hasFile('photo')) {
            if ($member->photo_path) {
                Storage::disk('public')->delete($member->photo_path);
            }
            $validated['photo_path'] = \App\Services\ImageCompressor::store($request->file('photo'), 'members/photos');
            @chmod(storage_path('app/public/' . $validated['photo_path']), 0644);
            @chmod(storage_path('app/public/members/photos'), 0755);
            @chmod(storage_path('app/public/members'), 0755);
            @chmod(storage_path('app/public'), 0755);
        }

        $member->update($validated);

        // Update user account details as well
        $user->update([
            'name' => $validated['name_en'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? $user->email,
        ]);

        return redirect()->route('member.dashboard')
            ->with('success', 'আপনার প্রোফাইল তথ্য সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Update Member Password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে!');
    }
}
