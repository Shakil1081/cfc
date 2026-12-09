<?php

namespace Database\Seeders;

use App\Models\Committee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database for Production.
     */
    public function run(): void
    {
        // 1. Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Create Spatie Permissions
        $permissions = [
            'view-dashboard',
            'view-members',
            'verify-members',
            'approve-payments',
            'issue-id-cards',
            'edit-members',
            'delete-members',
            'export-data',
            'manage-users',
            'manage-roles',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // 3. Create Spatie Roles
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $verifierRole = Role::firstOrCreate(['name' => 'verifier', 'guard_name' => 'web']);
        $memberRole = Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'event_manager', 'guard_name' => 'web']);

        // Assign Permissions to Roles
        $superAdminRole->syncPermissions(Permission::all());
        
        $adminRole->syncPermissions([
            'view-dashboard',
            'view-members',
            'verify-members',
            'approve-payments',
            'issue-id-cards',
            'edit-members',
            'export-data',
        ]);

        $verifierRole->syncPermissions([
            'view-dashboard',
            'view-members',
            'verify-members',
            'issue-id-cards',
        ]);

        // 4. Super admin: created only if missing, never overwritten (safe to re-run on the live site).
        //    Password comes from SEED_SUPERADMIN_PASSWORD in .env, otherwise a random one is printed once.
        $superAdmin = User::where('email', 'shakilaust1@gmail.com')->first();
        if (!$superAdmin) {
            $password = env('SEED_SUPERADMIN_PASSWORD') ?: \Illuminate\Support\Str::password(14, symbols: false);
            $superAdmin = User::create([
                'name' => 'Shakil Hossain (Super Admin)',
                'email' => 'shakilaust1@gmail.com',
                'role' => 'super_admin',
                'is_active' => true,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]);
            if (!env('SEED_SUPERADMIN_PASSWORD') && $this->command) {
                $this->command->warn('Super admin created. Temporary password: ' . $password . '  (change it after first login)');
            }
        }
        $superAdmin->syncRoles(['super_admin']);

        // (No default "admin@cfclub.org / password123" account any more: create admins from Admin → Users.)

        // 6. Create Base Official Committee Structure (Empty, ready for real members)
        Committee::firstOrCreate(
            ['name_en' => 'Executive Committee 2026-2027'],
            [
                'name_bn' => 'ক্লাব কার্যনির্বাহী পরিষদ ২০২৬-২০২৭',
                'committee_type' => 'executive',
                'session_year' => '2026-2027',
                'term_start' => '2026-01-01',
                'term_end' => '2027-12-31',
                'description' => 'চন্দ্রিমা ফিটনেস ক্লাবের সামগ্রিক পরিচালনা, নীতি নির্ধারণ এবং শৃঙ্খলা রক্ষায় দায়িত্বপ্রাপ্ত কার্যনির্বাহী পরিষদ।',
                'is_active' => true,
            ]
        );

        Committee::firstOrCreate(
            ['name_en' => 'Fitness & Ground Management Sub-Committee 2026'],
            [
                'name_bn' => 'ফিটনেস ও মাঠ পরিচালনা উপ-কমিটি ২০২৬',
                'committee_type' => 'sub_committee',
                'session_year' => '2026',
                'term_start' => '2026-01-01',
                'term_end' => '2026-12-31',
                'description' => 'সকালের ওয়ার্ম-আপ সেশন পরিচালনা, মাঠের শৃঙ্খলা ও ফিটনেস সরঞ্জামাদি রক্ষণাবেক্ষণ।',
                'is_active' => true,
            ]
        );

        // 7. Seed Default Site Settings
        $defaultSettings = [
            'site_name_bn' => ['চন্দ্রিমা ফিটনেস ক্লাব', 'general'],
            'facebook_url' => ['https://www.facebook.com/ChandrimaFitnessClub', 'contact'],
            'site_name_en' => ['CF Club (Chandrima Fitness Club)', 'general'],
            'tagline_bn' => ['সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন', 'general'],
            'tagline_en' => ['Healthy Body, Peaceful Mind, Busy & Happy Life', 'general'],
            'about_short' => ['একটি সম্পূর্ণ স্বেচ্ছাসেবী ও কমিউনিটি ভিত্তিক সকালের ফিটনেস ক্লাব। নিয়মিত ব্যায়াম, সুস্থ জীবনযাপন এবং সামাজিক সম্প্রীতি গড়ে তোলাই আমাদের লক্ষ্য।', 'general'],
            'address_bn' => ['এভিনিউ-০১, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা-১২০৭', 'contact'],
            'contact_phone' => ['01854-444071', 'contact'],
            'whatsapp_number' => ['01854-444071', 'contact'],
            'contact_email' => ['info@cfclub.org', 'contact'],
            'shift_morning' => ['সকাল ৬:০০ - ১০:০০', 'shifts'],
            'shift_ladies' => ['দুপুর ১২:০০ - ৪:০০', 'shifts'],
            'shift_evening' => ['বিকাল ৫:০০ - ১০:০০', 'shifts'],
            'membership_fee' => ['0', 'general'],
            'meta_title' => ['CF Club (সিএফ ক্লাব) - চন্দ্রিমা ফিটনেস ক্লাব | সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন', 'seo'],
            'meta_description' => ['চন্দ্রিমা ফিটনেস ক্লাব (CF Club) এভিনিউ-০১, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা। অনলাইন স্থায়ী সদস্যপদ আবেদন ফরম, পরিচালনা কমিটি, ইভেন্ট ও স্বাস্থ্য নির্দেশিকা।', 'seo'],
            'meta_keywords' => ['CF Club, চন্দ্রিমা ফিটনেস ক্লাব, ফিটনেস ক্লাব ঢাকা, মোহাম্মদপুর ফিটনেস, রানিং ক্লাব, সকালের ব্যায়াম, গ্রীন সিটি ক্লাব', 'seo'],
            'meta_author' => ['CF Club Executive Committee', 'seo'],
            'guidelines_purpose_bn' => ['CF Club একটি সম্পূর্ণ স্বেচ্ছাসেবী ও বিনামূল্যের সকালের ফিটনেস ক্লাব। আমাদের লক্ষ্য হলো নিয়মিত ব্যায়াম, সুস্থ জীবনযাপন, শৃঙ্খলা, পারস্পরিক সম্মান এবং সামাজিক সম্প্রীতি গড়ে তোলা। এই ক্লাবে সকল ধর্ম, বয়স ও পেশার মানুষ সমানভাবে অংশগ্রহণ করতে পারবেন।', 'guidelines'],
            'guidelines_purpose_en' => ['CF Club is a voluntary and free morning fitness club that promotes regular exercise, a healthy lifestyle, discipline, mutual respect, and community harmony. People of all ages, religions, and backgrounds are welcome.', 'guidelines'],
            'guidelines_reg_process' => ["সঠিক তথ্য দিয়ে নিবন্ধন করতে হবে।\nনিবন্ধনের পর তথ্য যাচাই করা হবে।\nযাচাই সম্পন্ন হলে সদস্যপদ অনুমোদিত হবে।\nঅনুমোদিত সদস্যকে অফিসিয়াল CF Club ID Card প্রদান করা হবে।", 'guidelines'],
            'guidelines_member_duties' => ["সময়মতো উপস্থিত থাকতে হবে।\nপ্রশিক্ষকের নির্দেশনা অনুসরণ করতে হবে।\nনিজের শারীরিক সক্ষমতা অনুযায়ী ব্যায়াম করতে হবে।\nঅন্য সদস্যদের প্রতি সম্মানজনক আচরণ করতে হবে।\nক্লাবের পরিবেশ পরিষ্কার-পরিচ্ছন্ন রাখতে সহযোগিতা করতে হবে।", 'guidelines'],
            'guidelines_safety_bn' => ["ব্যায়াম শুরুর আগে ওয়ার্ম-আপ করুন।\nআরামদায়ক পোশাক ও জুতা পরিধান করুন।\nপর্যাপ্ত পানি পান করুন।\nশরীরের সক্ষমতার বাইরে কোনো ব্যায়াম করবেন না।\nমাথা ঘোরা, বুকে ব্যথা, শ্বাসকষ্ট বা তীব্র ব্যথা অনুভব করলে সঙ্গে সঙ্গে ব্যায়াম বন্ধ করে প্রশিক্ষককে জানান।\nঅনুমতি ছাড়া কোনো ব্যায়াম সরঞ্জাম ব্যবহার করবেন না।", 'guidelines'],
            'guidelines_safety_en' => ["Warm up before exercising.\nWear comfortable clothing and suitable shoes.\nStay hydrated.\nExercise according to your fitness level.\nStop immediately if you experience chest pain, dizziness, severe pain, or unusual shortness of breath.\nUse equipment only with proper guidance.", 'guidelines'],
            'guidelines_health_decl_bn' => ['যদি আপনার কোনো শারীরিক সমস্যা, আঘাত বা এমন কোনো অবস্থা থাকে যা ব্যায়ামে প্রভাব ফেলতে পারে, তাহলে অনুগ্রহ করে ক্লাব কর্তৃপক্ষকে জানান।', 'guidelines'],
            'guidelines_health_decl_en' => ['Please inform the club authority if you have any physical condition, injury, or limitation that may affect your participation.', 'guidelines'],
            'guidelines_conduct_rules' => ["ধর্ম, বয়স বা লিঙ্গের ভিত্তিতে বৈষম্য।\nঅশালীন ভাষা বা অপমানজনক আচরণ।\nমারামারি বা হুমকি।\nক্লাবের সম্পত্তি নষ্ট করা।\nঅন্যের নিরাপত্তা বিঘ্নিত করে এমন আচরণ।", 'guidelines'],
            'guidelines_id_policy' => ["শুধুমাত্র যাচাইকৃত সদস্য আইডি কার্ড পাবেন।\nআইডি কার্ড অন্য কাউকে ব্যবহার করতে দেওয়া যাবে না।\nহারিয়ে গেলে দ্রুত ক্লাব কর্তৃপক্ষকে জানাতে হবে।\nনিয়ম ভঙ্গ করলে সদস্যপদ স্থগিত বা বাতিল হতে পারে।", 'guidelines'],
        ];

        // Only add settings that don't exist yet: never overwrite what the admin has changed
        foreach ($defaultSettings as $key => $data) {
            \App\Models\Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $data[0], 'group' => $data[1]]
            );
        }

        // Free morning exercise event (created once; edit it later from Admin → ইভেন্ট)
        if (\Illuminate\Support\Facades\Schema::hasColumn('events', 'is_free')) {
            \App\Models\Event::firstOrCreate(
                ['slug' => 'free-morning-exercise'],
                [
                    'banner_path' => 'images/events/morning-exercise.png',
                    'title_bn' => 'ফ্রি সকালের ব্যায়াম',
                    'title_en' => 'Free Morning Exercise',
                    'event_type' => 'morning_exercise',
                    'is_free' => true,
                    'description' => "প্রতিদিন সকালে একসাথে ব্যায়াম — সম্পূর্ণ ফ্রি!

ওয়ার্ম-আপ, হালকা দৌড়, স্ট্রেচিং ও ফ্রি-হ্যান্ড এক্সারসাইজ। ক্লাবের সকল সদস্যদের জন্য সম্পূর্ণ ফ্রি। আরামদায়ক পোশাক ও জুতা পরে আসুন, সাথে পানি রাখুন।

সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন 💚",
                    'venue' => 'চন্দ্রিমা উদ্যান, ঢাকা',
                    'event_date' => now()->addDay()->toDateString(),
                    'event_time' => 'সকাল ৬:০০ - ৭:০০',
                    'target_fund' => 0,
                    'min_donation' => 0,
                    'status' => 'active',
                    'is_published' => true,
                    'show_accounts' => false,
                ]
            );

            // Winter badminton (created once; edit date/time/place from Admin → ইভেন্ট)
            \App\Models\Event::firstOrCreate(
                ['slug' => 'winter-badminton'],
                [
                    'banner_path' => 'images/events/winter-badminton.png',
                    'title_bn' => 'শীতকালীন ব্যাডমিন্টন',
                    'title_en' => 'Winter Badminton',
                    'event_type' => 'badminton',
                    'is_free' => true,
                    'description' => "❄️ শীতকালীন খেলাধুলার দারুণ সুযোগ!

শীতের আনন্দ উপভোগ করুন ব্যাডমিন্টনের সঙ্গে। খেলাধুলায় অংশ নিন, সুস্থ থাকুন এবং গড়ে তুলুন নতুন বন্ধুত্ব।

ক্লাবের সকল সদস্যদের জন্য সম্পূর্ণ ফ্রি।",
                    'venue' => 'চন্দ্রিমা উদ্যান, ঢাকা',
                    'event_date' => now()->toDateString(),
                    'end_date' => now()->month >= 10 ? now()->addYear()->startOfYear()->addMonths(1)->endOfMonth()->toDateString() : now()->startOfYear()->addMonths(1)->endOfMonth()->toDateString(),
                    'event_time' => 'সন্ধ্যা ৭:০০ - রাত ১০:০০',
                    'target_fund' => 0,
                    'min_donation' => 0,
                    'status' => 'active', // running now
                    'is_published' => true,
                    'show_accounts' => false,
                ]
            );

            // Winter picnic: announced, details (date, place, fee) to be added later from Admin → ইভেন্ট
            \App\Models\Event::firstOrCreate(
                ['slug' => 'winter-picnic'],
                [
                    'banner_path' => 'images/events/winter-picnic.png',
                    'title_bn' => 'শীতকালীন পিকনিক',
                    'title_en' => 'Winter Picnic',
                    'event_type' => 'entertainment',
                    'is_free' => false,
                    'description' => "চন্দ্রিমা ফিটনেস ক্লাবের উদ্যোগে আসছে আনন্দঘন শীতকালীন পিকনিক!

আনন্দ, আড্ডা, খেলাধুলা আর সুন্দর কিছু মুহূর্তের অপেক্ষায় থাকুন।

📢 বিস্তারিত আসছে খুব শিগগিরই!",
                    'venue' => 'শীঘ্রই জানানো হবে',
                    'event_date' => now()->addMonth()->toDateString(),
                    'event_time' => null,
                    'target_fund' => 0,
                    'min_donation' => 0,
                    'status' => 'upcoming',
                    'is_published' => true,
                    'show_accounts' => false,
                ]
            );

            // Winter badminton was first seeded as "upcoming"; it is running now (only fixes that untouched state)
            \App\Models\Event::where('slug', 'winter-badminton')->where('status', 'upcoming')
                ->update(['status' => 'active', 'event_date' => now()->toDateString()]);

            // Winter badminton from an earlier seed run: add its end date (end of February) if missing. Morning exercise has none: it continues.
            if (\Illuminate\Support\Facades\Schema::hasColumn('events', 'end_date')) {
                \App\Models\Event::where('slug', 'winter-badminton')->whereNull('end_date')
                    ->update(['end_date' => (now()->month >= 10 ? now()->addYear()->startOfYear() : now()->startOfYear())->addMonths(1)->endOfMonth()->toDateString()]);
            }

            // Events created by an earlier seed run get their banner too (only if they have none)
            foreach (['free-morning-exercise' => 'morning-exercise', 'winter-badminton' => 'winter-badminton', 'winter-picnic' => 'winter-picnic'] as $slug => $img) {
                \App\Models\Event::where('slug', $slug)->whereNull('banner_path')->update(['banner_path' => 'images/events/' . $img . '.png']);
            }
        }
    }
}
