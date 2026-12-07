<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Citizen;
use App\Models\FamilyCard;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FamilyCardSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->first();

        $branch = Branch::query()->first();

        $heads = Citizen::query()
            ->where('gender', 'male')
            ->where('verification_status', 'approved')
            ->orderBy('created_at')
            ->limit(5)
            ->get();

        if (! $user || ! $branch || ! $branch->is_active || $heads->count() < 5) {
            throw new RuntimeException('يجب توفر مستخدم وفرع نشط وخمسة رؤساء أسر معتمدين.');
        }

        DB::transaction(function () use ($user, $branch, $heads) {
            foreach ($heads as $head) {
                $cardNumber = '';

                do {
                    $cardNumber = '';

                    for ($j = 0; $j < 11; $j++) {
                        $cardNumber .= (string) random_int(0, 9);
                    }
                } while (
                    FamilyCard::withTrashed()
                        ->where('card_number', $cardNumber)
                        ->exists()
                );

                FamilyCard::create([
                    'head_id' => $head->id,
                    'branch_id' => $branch->id,
                    'card_number' => $cardNumber,
                    'witness_1_front' => 'family-cards/witnesses/01M86YSXF60256X628D1YBPP9G.jpg',
                    'witness_1_back' => 'family-cards/witnesses/01M86YSXFA0VRAXMXWRGXMQR38.jpg',
                    'witness_2_front' => 'family-cards/witnesses/01M86YSXFF2AES9B2S5SK0XQ9A.jpeg',
                    'witness_2_back' => 'family-cards/witnesses/01M86YSXFKAZVMBV371XGXHKGN.jpeg',
                    'issue_date' => null,
                    'expiry_date' => null,
                    'status' => 'pending',
                    'notes' => null,
                    'rejection_reason' => null,
                    'print_count' => 0,
                    'issued_by' => $user->id,
                    'approved_by' => null,
                    'approved_at' => null,
                ]);
            }
        });
    }
}
