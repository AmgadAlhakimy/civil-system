<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $aden = Branch::where('code', 'ADN-01')->first();
        $taiz = Branch::where('code', 'TIZ-01')->first();

        $employee01 = User::updateOrCreate(
            ['email' => 'zobir@civil.gov'],
            [
                'name' => 'zobir',
                'full_name' => 'الزبير محمد صلاح',
                'phone' => '777100002',
                'password' => Hash::make('password@123'),
                'must_change_password' => true,
                'account_type' => 'employee',
                'branch_id' => $aden?->id,
                'status' => 'active',
            ]
        );

        $employee01->syncRoles([
            'موظف التسجيل',
            'المعتمد',
        ]);

        $employee02 = User::updateOrCreate(
            ['email' => 'yonis@civil.gov'],
            [
                'name' => 'yonis',
                'full_name' => 'يونس عبد الباسط جازم',
                'phone' => '777100003',
                'password' => Hash::make('password@123'),
                'must_change_password' => true,
                'account_type' => 'employee',
                'branch_id' => $taiz?->id,
                'status' => 'active',
            ]
        );

        $employee02->syncRoles([
            'موظف الجوازات',
            'المعتمد',
        ]);

        $employee02 = User::updateOrCreate(
            ['email' => 'mohammed@civil.gov'],
            [
                'name' => 'mohammed',
                'full_name' => 'محمد رياض الفضل',
                'phone' => '777100004',
                'password' => Hash::make('password@123'),
                'must_change_password' => true,
                'account_type' => 'employee',
                'branch_id' => $taiz?->id,
                'status' => 'active',
            ]
        );

        $employee02->syncRoles([
            'موظف الجوازات',
            'المعتمد',
        ]);
    }
}
