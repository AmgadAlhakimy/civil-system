<?php

namespace App\Filament\Resources\Backups\Pages;

use App\Filament\Resources\Backups\BackupResource;
use App\Models\Backup;
use App\Services\BackupService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Throwable;

class CreateBackup extends CreateRecord
{
    protected static string $resource = BackupResource::class;

    public function mount(): void
    {
        abort_unless(
            auth()->user()?->can('backups.create_full'),
            403
        );

        parent::mount();
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction(),
            $this->getCancelFormAction(),
        ];
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()
            ->label('إنشاء نسخة احتياطية كاملة')
            ->icon('heroicon-o-archive-box-arrow-down')
            ->requiresConfirmation()
            ->modalHeading('تأكيد إنشاء نسخة احتياطية كاملة')
            ->modalDescription(
                'سيتم إنشاء نسخة احتياطية كاملة تشمل قاعدة البيانات وملفات النظام المهمة. قد تستغرق العملية بعض الوقت.'
            )
            ->modalSubmitActionLabel('نعم، إنشاء النسخة')
            ->modalCancelActionLabel('إلغاء');
    }

    protected function handleRecordCreation(array $data): Backup
    {
        abort_unless(
            auth()->user()?->can('backups.create_full'),
            403
        );

        try {
            return app(BackupService::class)->create(
                type: 'manual',
                notes: $data['notes'] ?? null,
                userId: auth()->id()
            );
        } catch (Throwable $e) {
            report($e);

            Notification::make()
                ->title('فشل إنشاء النسخة الاحتياطية')
                ->body($e->getMessage())
                ->danger()
                ->persistent()
                ->send();

            $this->halt();

            throw $e;
        }
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'تم إنشاء النسخة الاحتياطية الكاملة بنجاح';
    }
}
