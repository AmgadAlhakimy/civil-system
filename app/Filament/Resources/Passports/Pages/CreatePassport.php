<?php

namespace App\Filament\Resources\Passports\Pages;

use App\Filament\Resources\Passports\PassportResource;
use App\Models\Citizen;
use App\Models\Passport;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class CreatePassport extends CreateRecord
{
    protected static string $resource = PassportResource::class;

    protected function authorizeAccess(): void
    {
        parent::authorizeAccess();

        if (! auth()->user()?->can('passports.create')) {
            throw new AuthorizationException(
                'ليس لديك صلاحية إنشاء جوازات السفر.'
            );
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function handleRecordCreation(array $data): Passport
    {
        $existingPassport = Passport::query()
            ->where('citizen_id', $data['citizen_id'])
            ->where('type', $data['type'])
            ->whereIn('status', ['pending', 'active'])
            ->exists();

        if ($existingPassport) {
            Notification::make()
                ->danger()
                ->title('لا يمكن إنشاء الجواز')
                ->body(
                    'هذا المواطن لديه بالفعل طلب جواز من نفس النوع قيد المعالجة أو جواز ساري المفعول.'
                )
                ->send();

            $this->halt();
        }

        return DB::transaction(function () use ($data): Passport {
            $citizen = Citizen::query()
                ->findOrFail($data['citizen_id']);

            $citizen->first_name_en = $data['citizen_first_name_en'];
            $citizen->father_name_en = $data['citizen_father_name_en'];
            $citizen->middle_name_en = $data['citizen_middle_name_en'];
            $citizen->last_name_en = $data['citizen_last_name_en'];
            $citizen->birth_place_en = $data['citizen_birth_place_en'];
            $citizen->occupation_en = $data['citizen_occupation_en'];

            $citizen->save();

            $issueDate = now();

            $passport = new Passport();

            $passport->citizen_id = $data['citizen_id'];
            $passport->previous_passport_id = $data['previous_passport_id'] ?? null;
            $passport->passport_number = $this->generatePassportNumber();
            $passport->governorate_id = $data['governorate_id'];
            $passport->type = $data['type'];
            $passport->witness_1_front = $data['witness_1_front'] ?? null;
            $passport->witness_1_back = $data['witness_1_back'] ?? null;
            $passport->witness_2_front = $data['witness_2_front'] ?? null;
            $passport->witness_2_back = $data['witness_2_back'] ?? null;
            $passport->notes = $data['notes'] ?? null;

            $passport->issued_by = auth()->id();

            $passport->status = 'active';
            $passport->issue_date = $issueDate->toDateString();
            $passport->expiry_date = $issueDate
                ->copy()
                ->addYears($passport->validityYears())
                ->toDateString();

            $passport->approved_by = auth()->id();
            $passport->approved_at = $issueDate;
            $passport->print_count = 0;

            $passport->save();

            return $passport;
        });
    }

    private function generatePassportNumber(): string
    {
        do {
            $number = str_pad(
                (string) random_int(0, 99999999),
                8,
                '0',
                STR_PAD_LEFT
            );
        } while (
            Passport::query()
                ->where('passport_number', $number)
                ->exists()
        );

        return $number;
    }
}
