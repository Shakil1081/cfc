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
        $superAdmin = User::updateOrCreate(
            ['email' => 'shakilaust1@gmail.com'],
            [
                'name' => 'Shakil Hossain (Super Admin)',
                'role' => 'super_admin',
                'phone' => '01711002233',
                'is_active' => true,
                'password' => Hash::make('12121990'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->syncRoles(['super_admin']);

        // 5. Create General Admin User (CF Club Admin)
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

        // 6. Create Base Official Committee Structure (Empty, ready for real members)
        Committee::updateOrCreate(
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

        Committee::updateOrCreate(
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
    }
}
