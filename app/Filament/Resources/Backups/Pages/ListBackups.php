<?php

namespace App\Filament\Resources\Backups\Pages;

use App\Filament\Resources\Backups\BackupResource;
use App\Services\BackupRestoreService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ListBackups extends ListRecords
{
    protected static string $resource = BackupResource::class;

    public function mount(): void
    {
        abort_unless(
            auth()->user()?->can('backups.view'),
            403
        );

        parent::mount();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('createFullBackup')
                ->label('إنشاء نسخة احتياطية')
                ->icon('heroicon-o-server-stack')
                ->color('success')
                ->url(
                    fn (): string => BackupResource::getUrl('create')
                )
                ->visible(
                    fn (): bool => auth()->user()?->can('backups.create_full') ?? false
                ),

            Action::make('restoreExternal')
                ->label('استعادة نسخة خارجية')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('warning')
                ->visible(
                    fn (): bool => auth()->user()?->can('backups.restore') ?? false
                )
                ->schema([
                    FileUpload::make('archive')
                        ->label('ملف النسخة الاحتياطية الكاملة')
                        ->disk('local')
                        ->directory('backup-temp/external-restore')
                        ->visibility('private')
                        ->acceptedFileTypes([
                            'application/zip',
                            'application/x-zip-compressed',
                        ])
                        ->required()
                        ->live(),
                ])
                ->modalHeading('استعادة نسخة احتياطية كاملة')
                ->modalDescription(
                    'ارفع ملف النسخة الاحتياطية الكاملة. سيستعيد النظام قاعدة البيانات وملفات التخزين، وستُنشأ نسخة وقائية قبل تنفيذ الاستعادة.'
                )
                ->modalSubmitActionLabel('بدء الاستعادة')
                ->modalCancelActionLabel('إلغاء')
                ->action(function (array $data): void {
                    abort_unless(
                        auth()->user()?->can('backups.restore'),
                        403
                    );

                    $disk = Storage::disk('local');
                    $archivePath = $data['archive'] ?? null;

                    if (! is_string($archivePath) || $archivePath === '') {
                        Notification::make()
                            ->title('لم يتم تحديد ملف النسخة الاحتياطية')
                            ->danger()
                            ->send();

                        return;
                    }

                    try {
                        if (! $disk->exists($archivePath)) {
                            throw new RuntimeException(
                                'ملف النسخة الاحتياطية غير موجود.'
                            );
                        }

                        $absolutePath = $disk->path($archivePath);

                        app(BackupRestoreService::class)->restoreExternal(
                            $absolutePath
                        );

                        Notification::make()
                            ->title('تمت استعادة النسخة الاحتياطية الكاملة بنجاح')
                            ->success()
                            ->send();

                    } catch (Throwable $exception) {
                        report($exception);

                        Notification::make()
                            ->title('تعذرت استعادة النسخة الاحتياطية')
                            ->body($exception->getMessage())
                            ->danger()
                            ->persistent()
                            ->send();

                    } finally {
                        if ($disk->exists($archivePath)) {
                            $disk->delete($archivePath);
                        }
                    }
                }),
        ];
    }
}
