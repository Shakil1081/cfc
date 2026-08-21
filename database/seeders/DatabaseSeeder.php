<?php

namespace Database\Seeders;

use App\Models\Committee;
use App\Models\CommitteeApplication;
use App\Models\CommitteeMember;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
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

        // 4. Create Super Admin User (Shakil Hossain)
        $superAdmin1 = User::updateOrCreate(
            ['email' => 'shakilaust1@gmail.com'],
            [
                'name' => 'Shakil Hossain (Super Admin)',
                'role' => 'super_admin',
                'phone' => '01711000000',
                'is_active' => true,
                'password' => Hash::make('12121990'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin1->syncRoles(['super_admin']);

        // Also alias shakilaust81@gmail.com
        $superAdmin2 = User::updateOrCreate(
            ['email' => 'shakilaust81@gmail.com'],
            [
                'name' => 'Shakil Hossain',
                'role' => 'super_admin',
                'phone' => '01711000000',
                'is_active' => true,
                'password' => Hash::make('12121990'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin2->syncRoles(['super_admin']);

        // 5. Create General Admin User
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@cfclub.org'],
            [
                'name' => 'CF Club Admin',
                'role' => 'admin',
                'phone' => '01800000000',
                'is_active' => true,
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $adminUser->syncRoles(['admin']);

        // 6. Create General Member Users & Sample Members
        $sampleMembers = [
            [
                'user' => [
                    'name' => 'Shakil Hossain',
                    'email' => 'shakil@example.com',
                    'phone' => '01711002233',
                    'password' => Hash::make('01711002233'),
                ],
                'form_id' => 'CFC-2026-1001',
                'member_id' => 'CFC-PERM-1001',
                'name_bn' => 'শাকিল হোসেন',
                'name_en' => 'Shakil Hossain',
                'father_husband_name' => 'মোঃ দেলোয়ার হোসেন',
                'mother_name' => 'রোকেয়া বেগম',
                'dob' => '1996-05-14',
                'blood_group' => 'B+',
                'nid_passport' => '19962691234567890',
                'occupation' => 'সফটওয়্যার প্রকৌশলী',
                'present_address' => 'বাসা-১২, রোড-০৪, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা',
                'permanent_address' => 'গ্রাম: শ্রীপুর, থানা: মির্জাপুর, জেলা: টাঙ্গাইল',
                'phone' => '01711002233',
                'email' => 'shakil@example.com',
                'emergency_contact_person' => 'মোঃ দেলোয়ার হোসেন',
                'emergency_contact_phone' => '01811223344',
                'emergency_contact_relation' => 'পিতা',
                'height' => '5.9 feet',
                'weight' => '72 kg',
                'fitness_experience' => '২ বছর রানিং ও ফ্রি-হ্যান্ড এক্সারসাইজ',
                'has_medical_issue' => false,
                'medical_issue_details' => null,
                'membership_type' => 'Permanent Membership',
                'shift' => 'morning',
                'membership_fee' => 1000.00,
                'paid_amount' => 1000.00,
                'paid_amount_words' => 'এক হাজার টাকা মাত্র',
                'status' => 'id_card_issued',
                'receipt_no' => 'REC-2026-001',
                'approved_by' => 'Shakil Hossain (Super Admin)',
                'approved_at' => now()->subDays(5),
                'terms_accepted' => true,
                'rules_agreed' => true,
                'admin_notes' => 'নিয়মিত উপস্থিত থাকেন। ফি পরিশোধিত ও কার্ড বিতরণ সম্পন্ন।',
            ],
            [
                'user' => [
                    'name' => 'Nusrat Jahan',
                    'email' => 'nusrat@example.com',
                    'phone' => '01822334455',
                    'password' => Hash::make('01822334455'),
                ],
                'form_id' => 'CFC-2026-1002',
                'member_id' => 'CFC-PERM-1002',
                'name_bn' => 'নুসরাত জাহান',
                'name_en' => 'Nusrat Jahan',
                'father_husband_name' => 'মাহমুদুল হাসান',
                'mother_name' => 'সালমা পারভীন',
                'dob' => '1999-10-20',
                'blood_group' => 'O+',
                'nid_passport' => '19992697890123456',
                'occupation' => 'শিক্ষিকা',
                'present_address' => 'এভিনিউ-০১, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা-১২০৭',
                'permanent_address' => 'বাগানবাড়ি, কুমিল্লা সদর',
                'phone' => '01822334455',
                'email' => 'nusrat@example.com',
                'emergency_contact_person' => 'মাহমুদুল হাসান',
                'emergency_contact_phone' => '01911445566',
                'emergency_contact_relation' => 'স্বামী',
                'height' => '5.3 feet',
                'weight' => '58 kg',
                'fitness_experience' => 'যোগব্যায়াম ও অ্যারোবিক্স',
                'has_medical_issue' => false,
                'medical_issue_details' => null,
                'membership_type' => 'Permanent Membership',
                'shift' => 'ladies',
                'membership_fee' => 1000.00,
                'paid_amount' => 1000.00,
                'paid_amount_words' => 'এক হাজার টাকা মাত্র',
                'status' => 'verified',
                'receipt_no' => 'REC-2026-002',
                'approved_by' => 'Shakil Hossain (Super Admin)',
                'approved_at' => now()->subDays(2),
                'terms_accepted' => true,
                'rules_agreed' => true,
                'admin_notes' => 'ডকুমেন্ট ও ফি যাচাই সম্পন্ন। আইডি কার্ড প্রিন্ট অপেক্ষায়।',
            ],
            [
                'user' => [
                    'name' => 'Tanvir Ahmed',
                    'email' => 'tanvir@example.com',
                    'phone' => '01933445566',
                    'password' => Hash::make('01933445566'),
                ],
                'form_id' => 'CFC-2026-1003',
                'member_id' => 'CFC-PERM-1003',
                'name_bn' => 'তানভীর আহমেদ',
                'name_en' => 'Tanvir Ahmed',
                'father_husband_name' => 'আনোয়ার হোসেন',
                'mother_name' => 'লুৎফুন্নাহার',
                'dob' => '1994-03-12',
                'blood_group' => 'A+',
                'nid_passport' => '19942695556667778',
                'occupation' => 'ব্যবসায়ী',
                'present_address' => 'রোড-০২, চন্দ্রিমা হাউজিং, মোহাম্মদপুর, ঢাকা',
                'permanent_address' => 'ফেনী সদর, ফেনী',
                'phone' => '01933445566',
                'email' => 'tanvir@example.com',
                'emergency_contact_person' => 'আনোয়ার হোসেন',
                'emergency_contact_phone' => '01722889900',
                'emergency_contact_relation' => 'পিতা',
                'height' => '5.8 feet',
                'weight' => '78 kg',
                'fitness_experience' => 'জিম ও ওয়েট ট্রেইনিং',
                'has_medical_issue' => false,
                'medical_issue_details' => null,
                'membership_type' => 'Permanent Membership',
                'shift' => 'evening',
                'membership_fee' => 1000.00,
                'paid_amount' => 1000.00,
                'paid_amount_words' => 'এক হাজার টাকা মাত্র',
                'status' => 'verified',
                'receipt_no' => 'REC-2026-003',
                'approved_by' => 'Shakil Hossain (Super Admin)',
                'approved_at' => now()->subDay(),
                'terms_accepted' => true,
                'rules_agreed' => true,
                'admin_notes' => 'ফি পরিশোধিত ও সদস্যপদ অনুমোদিত।',
            ],
        ];

        $createdMembers = [];
        foreach ($sampleMembers as $data) {
            $userData = $data['user'];
            unset($data['user']);

            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'phone' => $userData['phone'],
                    'role' => 'member',
                    'is_active' => true,
                    'password' => $userData['password'],
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles(['member']);

            $data['user_id'] = $user->id;
            $member = Member::updateOrCreate(['form_id' => $data['form_id']], $data);
            $createdMembers[] = $member;
        }

        // 7. Create Executive Committee (২০২৬-২০২৭)
        $execCommittee = Committee::updateOrCreate(
            ['name_en' => 'Executive Committee 2026-2027'],
            [
                'name_bn' => 'কার্যনির্বাহী পরিষদ ২০২৬-২০২৭',
                'committee_type' => 'executive',
                'session_year' => '2026-2027',
                'term_start' => '2026-01-01',
                'term_end' => '2027-12-31',
                'description' => 'CF Club-এর সামগ্রিক কার্যক্রম পরিচালনা, নীতি নির্ধারণ, শৃঙ্খলা ও আর্থিক ব্যবস্থাপনার দায়িত্বে নিয়োজিত পরিচালনা পরিষদ।',
                'is_active' => true,
            ]
        );

        // Assign existing members to Executive Committee
        if (isset($createdMembers[0])) {
            CommitteeMember::updateOrCreate(
                ['committee_id' => $execCommittee->id, 'member_id' => $createdMembers[0]->id],
                [
                    'designation_bn' => 'সভাপতি',
                    'designation_en' => 'President',
                    'rank_order' => 1,
                    'status' => 'active',
                ]
            );
        }

        if (isset($createdMembers[1])) {
            CommitteeMember::updateOrCreate(
                ['committee_id' => $execCommittee->id, 'member_id' => $createdMembers[1]->id],
                [
                    'designation_bn' => 'সহ-সভাপতি (মহিলা বিষয়ক)',
                    'designation_en' => 'Vice President (Ladies Affairs)',
                    'rank_order' => 2,
                    'status' => 'active',
                ]
            );
        }

        if (isset($createdMembers[2])) {
            CommitteeMember::updateOrCreate(
                ['committee_id' => $execCommittee->id, 'member_id' => $createdMembers[2]->id],
                [
                    'designation_bn' => 'সাধারণ সম্পাদক',
                    'designation_en' => 'General Secretary',
                    'rank_order' => 3,
                    'status' => 'active',
                ]
            );
        }

        // 8. Create Sub-Committee: Fitness & Field Management
        $fitnessSubCommittee = Committee::updateOrCreate(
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

        // 9. Create Sample Committee Application
        CommitteeApplication::updateOrCreate(
            ['application_no' => 'CFC-COMM-2026-1001'],
            [
                'committee_id' => $fitnessSubCommittee->id,
                'member_id' => $createdMembers[2]->id ?? null,
                'member_id_input' => 'CFC-PERM-1003',
                'name_bn' => 'তানভীর আহমেদ',
                'name_en' => 'Tanvir Ahmed',
                'phone' => '01933445566',
                'email' => 'tanvir@example.com',
                'preferred_designation' => 'ক্রীড়া ও ফিটনেস সম্পাদক',
                'experience_plan' => 'আমি প্রতিদিন নিয়মিত সকালে উপস্থিত থাকি এবং মাঠের এক্সারসাইজ পরিচালনা ও শৃঙ্খলা বজায় রাখতে আগ্রহী।',
                'status' => 'pending',
            ]
        );
    }
}
