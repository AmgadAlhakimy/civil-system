<?php

namespace Database\Seeders;

use App\Models\Citizen;
use App\Models\FamilyCard;
use App\Models\FamilyMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FamilyMemberSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->first();

        $familyCards = FamilyCard::query()
            ->where('status', 'pending')
            ->whereDoesntHave('members')
            ->orderBy('created_at')
            ->limit(5)
            ->get();

        if (! $user || $familyCards->count() < 5) {
            throw new RuntimeException('يجب توفر مستخدم وخمس بطاقات عائلية جديدة.');
        }

        $headIds = $familyCards->pluck('head_id')->all();

        $usedCitizenIds = FamilyMember::query()
            ->pluck('citizen_id')
            ->merge($headIds)
            ->unique()
            ->all();

        $spouses = Citizen::query()
            ->where('gender', 'female')
            ->where('verification_status', 'approved')
            ->whereNotIn('id', $usedCitizenIds)
            ->orderBy('created_at')
            ->get();

        $children = Citizen::query()
            ->where('verification_status', 'approved')
            ->whereNotNull('birth_date')
            ->whereNotIn('id', $usedCitizenIds)
            ->orderBy('birth_date', 'desc')
            ->get();

        if ($spouses->count() < 5 || $children->count() < 10) {
            throw new RuntimeException('لا يوجد عدد كافٍ من الزوجات أو الأطفال المعتمدين.');
        }

        DB::transaction(function () use (
            $familyCards,
            $spouses,
            $children,
            $user
        ) {
            $spouseIndex = 0;
            $childIndex = 0;

            foreach ($familyCards as $familyCard) {
                $spouse = $spouses[$spouseIndex++];

                FamilyMember::create([
                    'family_card_id' => $familyCard->id,
                    'citizen_id' => $spouse->id,
                    'relationship' => 'spouse',
                    'is_active' => true,
                    'notes' => null,
                    'added_by' => $user->id,
                ]);

                for ($i = 0; $i < 2; $i++) {
                    $child = $children[$childIndex++];

                    FamilyMember::create([
                        'family_card_id' => $familyCard->id,
                        'citizen_id' => $child->id,
                        'relationship' => 'child',
                        'is_active' => true,
                        'notes' => null,
                        'added_by' => $user->id,
                    ]);
                }
            }
        });
    }
}
