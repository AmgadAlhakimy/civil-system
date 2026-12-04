<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            GovernorateDistrictSeeder::class,
            BranchSeeder::class,
            RolesAndPermissionsSeeder::class,
        ]);

        $admin = User::updateOrCreate(
            ['email' => 'admin@civil.gov'],
            [
                'name' => 'admin',
                'full_name' => 'أمجد عبد الرقيب الحكيمي',
                'phone' => '777100001',
                'password' => Hash::make('password@123'),
                'must_change_password' => true,
                'account_type' => 'employee',
                'branch_id' => Branch::where('code', 'SNA-01')->value('id'),
                'status' => 'active',
            ]
        );

        $admin->assignRole('مدير النظام');

        $this->call([
            UserSeeder::class,
            CitizenSeeder::class,
            PassportSeeder::class,
            IdentityCardSeeder::class,
            FamilyMemberSeeder::class,
            FamilyCardSeeder::class,
            BirthCertificateSeeder::class,
            DeathCertificateSeeder::class,
            SettingSeeder::class,
            ServiceFeeSeeder::class,
            ServiceRequestSeeder::class,
        ]);
    }
}
