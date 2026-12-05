<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\Branch;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        return auth()->user()?->can('users.create') ?? false;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['must_change_password'] = true;

        if (($data['account_type'] ?? null) === 'external') {
            $data['branch_id'] = null;
        } else {
            $branchIsActive = Branch::query()
                ->whereKey($data['branch_id'] ?? null)
                ->where('is_active', true)
                ->exists();

            if (! $branchIsActive) {
                throw ValidationException::withMessages([
                    'data.branch_id' => 'لا يمكن إسناد الموظف إلى فرع غير نشط، يرجى اختيار فرع نشط.',
                ]);
            }
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
