<?php
namespace App\Services\Requests;

use App\Models\IdentityCard;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IdentityCardRenewalHandler extends BaseServiceHandler
{
    public function getServiceTable(): string
    {
        return 'identity_cards';
    }

    public function approve(ServiceRequest $request, User $reviewer): array
    {
        try {
            return DB::transaction(function () use ($request, $reviewer) {

                $data = $request->data ?? [];

                if (is_string($data)) {
                    $data = json_decode($data, true) ?: [];
                }

                $cardNumber = trim((string) (
                    $data['cardNumber']
                    ?? $data['card_number']
                    ?? ''
                ));

                if ($cardNumber === '') {
                    throw new \RuntimeException('رقم البطاقة مفقود');
                }

                // البحث عن البطاقة القديمة وقفل سجلها أثناء التجديد
                $oldCard = IdentityCard::query()
                    ->where('national_id', $cardNumber)
                    ->lockForUpdate()
                    ->first();

                if (!$oldCard) {
                    throw new \RuntimeException('البطاقة القديمة غير موجودة');
                }

                $citizen = $oldCard->citizen;

                if (!$citizen) {
                    throw new \RuntimeException(
                        'المواطن المرتبط بالبطاقة غير موجود'
                    );
                }

                if (
                    $request->citizen_id &&
                    (string) $request->citizen_id !== (string) $citizen->id
                ) {
                    throw new \RuntimeException(
                        'البطاقة القديمة لا تخص المواطن المرتبط بالطلب'
                    );
                }

                // تحديث بيانات المواطن دون إنشاء مواطن جديد
                $this->syncCitizenFromRequest($citizen, $request);

                // الاحتفاظ بسجل البطاقة نفسه ورقمها القديم
                $oldCard->update([
                    'branch_id' => $request->branch_id
                        ?? $oldCard->branch_id,

                    'issue_date' => now()->toDateString(),

                    'expiry_date' => now()
                        ->addYears(10)
                        ->toDateString(),

                    'status' => 'active',

                    'issued_by' => $reviewer->id,

                    'approved_by' => $reviewer->id,

                    'approved_at' => now(),

                    'notes' => trim(
                        ($oldCard->notes
                            ? $oldCard->notes . "\n"
                            : '')
                        . 'تم تجديد البطاقة بتاريخ '
                        . now()->format('Y-m-d')
                        . ' مع الاحتفاظ بالرقم الوطني السابق.'
                    ),
                ]);

                $request->update([
                    'citizen_id' => $citizen->id,
                ]);

                return [
                    'success' => true,
                    'citizen_id' => $citizen->id,
                    'service_record_id' => $oldCard->id,
                    'previous_card_id' => $oldCard->id,
                    'national_id' => $oldCard->national_id,
                    'service_status' => 'active',
                ];
            });

        } catch (\Throwable $e) {

            Log::error('IdentityCardRenewalHandler failed', [
                'error' => $e->getMessage(),
                'request_id' => $request->id,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
