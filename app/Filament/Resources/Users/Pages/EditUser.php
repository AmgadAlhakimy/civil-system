<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\Branch;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected bool $passwordWasChanged = false;

    public static function canAccess(array $parameters = []): bool
    {
        return auth()->user()?->can('users.update') ?? false;
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()
                ->label('عرض المستخدم')
                ->icon('heroicon-o-eye')
                ->color('primary')
                ->visible(
                    fn (): bool => auth()->user()?->can('users.view') ?? false
                ),

            DeleteAction::make()
                ->label('حذف المستخدم')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->visible(
                    fn (): bool => auth()->user()?->can('users.delete') ?? false
                )
                ->requiresConfirmation()
                ->modalHeading('حذف المستخدم')
                ->modalDescription(
                    'هل أنت متأكد من حذف هذا المستخدم؟ يمكن استعادته من سلة المحذوفات.'
                )
                ->modalSubmitActionLabel('نعم، حذف')
                ->before(function (DeleteAction $action): void {
                    if (! $this->record->canBeDeleted()) {
                        Notification::make()
                            ->title('لا يمكن حذف المستخدم')
                            ->body(
                                'هذا المستخدم هو مدير لفرع. يجب تعيين مدير آخر للفرع أولًا ثم محاولة حذف المستخدم مرة أخرى.'
                            )
                            ->danger()
                            ->send();

                        $action->cancel();
                    }
                }),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->passwordWasChanged = filled($data['password'] ?? null);

        if ($this->passwordWasChanged) {
            $data['must_change_password'] = true;
        }

        if (($data['account_type'] ?? null) === 'external') {
            $data['branch_id'] = null;
        } else {
            $branchId = $data['branch_id'] ?? null;
            $currentBranchId = $this->record->branch_id;

            $branchIsActive = Branch::query()
                ->whereKey($branchId)
                ->where('is_active', true)
                ->exists();

            $isKeepingCurrentBranch = $branchId
                && (string) $branchId === (string) $currentBranchId;

            if (! $branchIsActive && ! $isKeepingCurrentBranch) {
                throw ValidationException::withMessages([
                    'data.branch_id' => 'لا يمكن إسناد الموظف إلى فرع غير نشط، يرجى اختيار فرع نشط.',
                ]);
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        if (! $this->passwordWasChanged) {
            return;
        }

        activity()
            ->causedBy(auth()->user())
            ->performedOn($this->record)
            ->event('password_changed')
            ->log('تم تغيير كلمة مرور المستخدم.');
    }

    public function mount(int|string $record): void
    {
        parent::mount($record);

        if ($this->record->trashed()) {
            Notification::make()
                ->title('المستخدم محذوف')
                ->body(
                    'هذا المستخدم موجود في سلة المحذوفات. يجب استعادة المستخدم أولًا قبل تعديله.'
                )
                ->danger()
                ->persistent()
                ->send();

            $this->redirect(
                UserResource::getUrl('index')
            );
        }
    }

    protected function getRedirectUrl(): string
    {
        return UserResource::getUrl('view', [
            'record' => $this->getRecord(),
        ]);
    }
}
