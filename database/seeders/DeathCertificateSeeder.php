<?php

namespace Database\Seeders;

use App\Models\Citizen;
use App\Models\DeathCertificate;
use App\Models\User;
use Illuminate\Database\Seeder;

class DeathCertificateSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if (! $user) {
            return;
        }

        $citizens = Citizen::query()
            ->where('is_active', true)
            ->where('verification_status', 'approved')
            ->whereNotIn('id', DeathCertificate::query()->select('deceased_id'))
            ->take(10)
            ->get();

        foreach ($citizens as $index => $citizen) {
            DeathCertificate::create([
                'deceased_id' => $citizen->id,

                'death_date' => now()
                    ->subYears($index + 1)
                    ->toDateString(),

                'cause_of_death' => [
                    'وفاة طبيعية',
                    'مرض',
                    'حادث',
                    'أسباب مرضية',
                    'سبب غير محدد',
                ][$index % 5],

                'place_of_death' => 'صنعاء',
                'witness_1_front' => 'death-certificates/witnesses/01M86YSXF60256X628D1YBPP9G.jpg',
                'witness_1_back' => 'death-certificates/witnesses/01M86YSXFA0VRAXMXWRGXMQR38.jpg',
                'witness_2_front' => 'death-certificates/witnesses/01M86YSXFF2AES9B2S5SK0XQ9A.jpeg',
                'witness_2_back' => 'death-certificates/witnesses/01M86YSXFKAZVMBV371XGXHKGN.jpeg',
                'issue_date' => null,
                'status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
                'notes' => null,
                'print_count' => 0,
                'issued_by' => $user->id,
            ]);
        }
    }
}
