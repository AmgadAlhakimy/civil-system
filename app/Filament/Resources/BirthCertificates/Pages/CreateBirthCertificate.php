<?php

namespace App\Filament\Resources\BirthCertificates\Pages;

use App\Filament\Resources\BirthCertificates\BirthCertificateResource;
use App\Models\BirthCertificate;
use App\Models\Citizen;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateBirthCertificate extends CreateRecord
{
    protected static string $resource = BirthCertificateResource::class;

    public function mount(): void
    {
        abort_unless(
            auth()->user()?->can('birth_certificates.create'),
            403
        );

        parent::mount();
    }

    public function getTitle(): string
    {
        return 'إصدار شهادة ميلاد';
    }

    protected function handleRecordCreation(array $data): BirthCertificate
    {
        return DB::transaction(function () use ($data): BirthCertificate {
            $child = Citizen::query()
                ->whereKey($data['child_id'])
                ->where('verification_status', 'approved')
                ->first();

            if (! $child) {
                Notification::make()
                    ->danger()
                    ->title('لا يمكن إصدار شهادة الميلاد')
                    ->body('يجب أن تكون بيانات الطفل معتمدة قبل إصدار الشهادة.')
                    ->send();

                $this->halt();
            }

            $fatherId = $data['father_id'] ?? null;
            $fatherFullName = trim((string) ($data['father_full_name'] ?? ''));

            $motherId = $data['mother_id'] ?? null;
            $motherFullName = trim((string) ($data['mother_full_name'] ?? ''));

            if (filled($fatherId) === filled($fatherFullName)) {
                Notification::make()
                    ->danger()
                    ->title('بيانات الأب غير مكتملة')
                    ->body('يجب اختيار الأب من المواطنين أو إدخال اسمه يدوياً، وليس كليهما.')
                    ->send();

                $this->halt();
            }

            if (filled($motherId) === filled($motherFullName)) {
                Notification::make()
                    ->danger()
                    ->title('بيانات الأم غير مكتملة')
                    ->body('يجب اختيار الأم من المواطنات أو إدخال اسمها يدوياً، وليس كليهما.')
                    ->send();

                $this->halt();
            }

            $father = null;

            if (filled($fatherId)) {
                $father = Citizen::query()
                    ->whereKey($fatherId)
                    ->where('verification_status', 'approved')
                    ->where('gender', 'male')
                    ->first();

                if (! $father) {
                    Notification::make()
                        ->danger()
                        ->title('بيانات الأب غير صالحة')
                        ->body('الأب المحدد غير موجود أو غير معتمد أو ليس من الذكور.')
                        ->send();

                    $this->halt();
                }
            }

            $mother = null;

            if (filled($motherId)) {
                $mother = Citizen::query()
                    ->whereKey($motherId)
                    ->where('verification_status', 'approved')
                    ->where('gender', 'female')
                    ->first();

                if (! $mother) {
                    Notification::make()
                        ->danger()
                        ->title('بيانات الأم غير صالحة')
                        ->body('الأم المحددة غير موجودة أو غير معتمدة أو ليست من الإناث.')
                        ->send();

                    $this->halt();
                }
            }

            $certificateExists = BirthCertificate::query()
                ->where('child_id', $data['child_id'])
                ->lockForUpdate()
                ->exists();

            if ($certificateExists) {
                Notification::make()
                    ->danger()
                    ->title('لا يمكن إصدار شهادة الميلاد')
                    ->body('توجد شهادة ميلاد مسجلة لهذا الطفل بالفعل.')
                    ->persistent()
                    ->send();

                $this->halt();
            }

            $data['father_id'] = $father?->id;
            $data['father_full_name'] = $father ? null : $fatherFullName;

            $data['mother_id'] = $mother?->id;
            $data['mother_full_name'] = $mother ? null : $motherFullName;

            $certificate = new BirthCertificate();

            $certificate->fill($data);

            $issueDate = now();

            $certificate->status = 'issued';
            $certificate->issued_by = auth()->id();
            $certificate->print_count = 0;
            $certificate->issue_date = $issueDate;
            $certificate->approved_by = auth()->id();
            $certificate->approved_at = $issueDate;

            $certificate->save();

            return $certificate;
        });
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'تم إصدار شهادة الميلاد بنجاح';
    }

    protected function getRedirectUrl(): string
    {
        return BirthCertificateResource::getUrl('index');
    }
}
