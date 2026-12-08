<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    /**
     * Show site settings page
     */
    public function index()
    {
        return view('admin.settings.index');
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        // Accept numbers typed with spaces or dashes ("01892 604444")
        $request->merge([
            'whatsapp_number' => \App\Models\Member::cleanPhone($request->input('whatsapp_number')),
            // Several numbers allowed ("01703 305309, 01892-604444"): digits only, comma separated
            'contact_phone' => collect(preg_split('/[,\/;]+/', (string) $request->input('contact_phone')))
                ->map(fn ($n) => \App\Models\Member::cleanPhone($n))->filter()->implode(', ') ?: null,
        ]);

        $validated = $request->validate([
            // General
            'site_name_bn' => 'nullable|string|max:255',
            'site_name_en' => 'nullable|string|max:255',
            'tagline_bn' => 'nullable|string|max:255',
            'tagline_en' => 'nullable|string|max:255',
            'about_short' => 'nullable|string',

            // Contact & Location
            'address_bn' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:100',
            'contact_email' => 'nullable|string|max:100',
            'emergency_phone' => 'nullable|string|max:100',
            'facebook_url' => 'nullable|url|max:255',
            'whatsapp_number' => ['nullable', 'regex:/^01[3-9]\d{8}$/'],

            // Shifts
            'shift_morning' => 'nullable|string|max:100',
            'shift_night' => 'nullable|string|max:100',
            'shift_ladies' => 'nullable|string|max:100',
            'shift_evening' => 'nullable|string|max:100',

            // SEO Meta
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'meta_author' => 'nullable|string|max:100',

            // Media uploads
            'site_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'site_favicon' => 'nullable|mimes:ico,png,jpg,jpeg,webp,svg|max:1024',
            'og_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',

            // Payment
            'bkash_number' => 'nullable|string|max:50',
            'nagad_number' => 'nullable|string|max:50',
            'rocket_number' => 'nullable|string|max:50',
            'bank_info' => 'nullable|string',
            'membership_fee' => 'nullable|numeric|min:0',

            // Guidelines Page Content
            'guidelines_purpose_bn' => 'nullable|string',
            'guidelines_purpose_en' => 'nullable|string',
            'guidelines_reg_process' => 'nullable|string',
            'guidelines_member_duties' => 'nullable|string',
            'guidelines_safety_bn' => 'nullable|string',
            'guidelines_safety_en' => 'nullable|string',
            'guidelines_health_decl_bn' => 'nullable|string',
            'guidelines_health_decl_en' => 'nullable|string',
            'guidelines_conduct_rules' => 'nullable|string',
            'guidelines_id_policy' => 'nullable|string',
        ]);

        // 1. Process Text Settings
        $fields = [
            'site_name_bn' => 'general',
            'site_name_en' => 'general',
            'tagline_bn' => 'general',
            'tagline_en' => 'general',
            'about_short' => 'general',
            'address_bn' => 'contact',
            'contact_phone' => 'contact',
            'contact_email' => 'contact',
            'emergency_phone' => 'contact',
            'facebook_url' => 'contact',
            'whatsapp_number' => 'contact',
            'shift_morning' => 'shifts',
            'shift_night' => 'shifts',
            'shift_ladies' => 'shifts',
            'shift_evening' => 'shifts',
            'meta_title' => 'seo',
            'meta_description' => 'seo',
            'meta_keywords' => 'seo',
            'meta_author' => 'seo',
            'bkash_number' => 'payment',
            'nagad_number' => 'payment',
            'rocket_number' => 'payment',
            'bank_info' => 'payment',
            'membership_fee' => 'general',
            'guidelines_purpose_bn' => 'guidelines',
            'guidelines_purpose_en' => 'guidelines',
            'guidelines_reg_process' => 'guidelines',
            'guidelines_member_duties' => 'guidelines',
            'guidelines_safety_bn' => 'guidelines',
            'guidelines_safety_en' => 'guidelines',
            'guidelines_health_decl_bn' => 'guidelines',
            'guidelines_health_decl_en' => 'guidelines',
            'guidelines_conduct_rules' => 'guidelines',
            'guidelines_id_policy' => 'guidelines',
        ];

        foreach ($fields as $key => $group) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key), $group);
            }
        }

        // 2. Process Logo Upload
        if ($request->hasFile('site_logo')) {
            $oldLogo = Setting::get('site_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            $logoPath = $request->file('site_logo')->store('settings/branding', 'public');
            Setting::set('site_logo', $logoPath, 'branding');
        }

        // 3. Process Favicon Upload
        if ($request->hasFile('site_favicon')) {
            $oldFavicon = Setting::get('site_favicon');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }
            $favPath = $request->file('site_favicon')->store('settings/branding', 'public');
            Setting::set('site_favicon', $favPath, 'branding');
        }

        // 4. Process OG Social Share Image Upload
        if ($request->hasFile('og_image')) {
            $oldOg = Setting::get('og_image');
            if ($oldOg && Storage::disk('public')->exists($oldOg)) {
                Storage::disk('public')->delete($oldOg);
            }
            $ogPath = $request->file('og_image')->store('settings/branding', 'public');
            Setting::set('og_image', $ogPath, 'branding');
        }

        Setting::clearCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'ওয়েবসাইটের লোগো, টাইটেল ও এসইও সেটিংস সফলভাবে আপডেট করা হয়েছে!');
    }
}
