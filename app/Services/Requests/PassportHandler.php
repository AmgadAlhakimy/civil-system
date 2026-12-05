<?php

namespace App\Services\Requests;

use App\Models\Passport;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PassportHandler extends BaseServiceHandler
{
    public function getServiceTable(): string
    {
        return 'passports';
    }

    /**
     * اعتماد طلب إصدار أو تجديد جواز السفر.
     *
     * عند التجديد:
     * - نربط الجواز الجديد بسجل الجواز السابق.
     * - ننشئ رقماً جديداً للجواز الجديد.
     * - يبقى الجواز السابق سارياً إلى أن يتم الاعتماد النهائي للجديد.
     * - عند الاعتماد النهائي فقط، يتم إلغاء الجواز السابق إذا كان سارياً.
     */
    public function approve(ServiceRequest $request, User $reviewer): array
    {
        try {
            return DB::transaction(function () use ($request, $reviewer) {
                $data = $request->data ?? [];

                if (is_string($data)) {
                    $data = json_decode($data, true) ?: [];
                }

                if (!is_array($data)) {
                    $data = (array) $data;
                }

                $isRenewal = in_array(
                    strtolower(trim((string) $request->service_key)),
                    ['renew_passport', 'renewal_passport'],
                    true
                );

                $oldPassport = null;

                if ($isRenewal) {
                    $oldPassportNumber = strtoupper(trim((string) (
                        $data['oldPassportNumber']
                        ?? $data['old_passport_number']
                        ?? ''
                    )));

                    // أرقام الجوازات الجديدة في النظام 8 أرقام.
                    // نقبل أيضاً الصيغة القديمة التي كان النظام يولدها (P + 8 Hex)
                    // حتى لا تتعطل طلبات التجديد للجوازات المسجلة سابقاً.
                    if (!preg_match('/^(?:[0-9]{8}|P[A-F0-9]{8})$/', $oldPassportNumber)) {
                        throw new \RuntimeException('رقم الجواز القديم غير صحيح');
                    }

                    $oldPassport = Passport::query()
                        ->where('passport_number', $oldPassportNumber)
                        ->lockForUpdate()
                        ->first();

                    if (!$oldPassport) {
                        throw new \RuntimeException('الجواز القديم غير موجود');
                    }

                    if (!in_array($oldPassport->status, ['active', 'expired'], true)) {
                        throw new \RuntimeException(
                            'لا يمكن تجديد جواز غير سارٍ أو ملغي أو مفقود أو تالف'
                        );
                    }

                    // لا تسمح بوجود طلب تجديد آخر مفتوح للجواز نفسه.
                    $hasOpenRenewal = Passport::query()
                        ->where('previous_passport_id', $oldPassport->id)
                        ->whereIn('status', ['pending', 'rejected'])
                        ->exists();

                    if ($hasOpenRenewal) {
                        throw new \RuntimeException(
                            'يوجد طلب تجديد سابق لهذا الجواز ولم يُحسم بعد'
                        );
                    }

                    // الجواز القديم هو المرجع المعتمد لهوية المواطن عند التجديد.
                    $citizen = $oldPassport->citizen;

                    if (!$citizen) {
                        throw new \RuntimeException(
                            'المواطن المرتبط بالجواز القديم غير موجود'
                        );
                    }

                    if (
                        $request->citizen_id &&
                        (string) $request->citizen_id !== (string) $citizen->id
                    ) {
                        throw new \RuntimeException(
                            'الجواز القديم لا يخص المواطن المرتبط بالطلب'
                        );
                    }
                } else {
                    // الإصدار الجديد يستمر باستخدام آلية البحث/الإنشاء الحالية.
                    $citizen = $this->findOrCreateCitizen($request);

                    if (!$citizen) {
                        throw new \RuntimeException(
                            'تعذر العثور على المواطن أو إنشاء سجله'
                        );
                    }
                }

                // الإبقاء على سلوك اعتماد بيانات المواطن الموجود في المعالج الأصلي.
                $citizen->update([
                    'verification_status' => 'approved',
                    'is_active' => true,
                    'verified_at' => $citizen->verified_at ?? now(),
                    'verified_by' => $citizen->verified_by ?? $reviewer->id,
                ]);

                $passportNumber = $this->generatePassportNumber();

                $passport = Passport::create([
                    'citizen_id' => $citizen->id,
                    'previous_passport_id' => $oldPassport?->id,
                    'passport_number' => $passportNumber,
                    'issuing_authority_ar' => 'مصلحة الأحوال المدنية',
                    'issuing_authority_en' => 'Civil Registry Authority',
                    'issue_date' => null,
                    'expiry_date' => null,
                    'type' => 'ordinary',
                    'status' => 'pending',
                    'issued_by' => $reviewer->id,
                    'approved_by' => null,
                    'approved_at' => null,
                    'notes' => $isRenewal
                        ? 'طلب تجديد للجواز السابق رقم: ' . $oldPassport->passport_number
                        : 'طلب إصدار جواز جديد - بانتظار الاعتماد النهائي',
                ]);

                $request->update([
                    'citizen_id' => $citizen->id,
                ]);

                return [
                    'success' => true,
                    'citizen_id' => $citizen->id,
                    'service_record_id' => $passport->id,
                    'passport_number' => $passport->passport_number,
                    'passport_status' => $passport->status,
                    'previous_passport_id' => $oldPassport?->id,
                    'previous_passport_number' => $oldPassport?->passport_number,
                    'message' => $isRenewal
                        ? 'تم إنشاء جواز جديد مرتبط بالجواز السابق، والجواز السابق يبقى سارياً حتى الاعتماد النهائي'
                        : 'تم حفظ سجل الجواز وهو بانتظار الاعتماد النهائي',
                ];
            });
        } catch (\Throwable $e) {
            Log::error('PassportHandler failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request_id' => $request->id,
                'service_key' => $request->service_key,
            ]);

            return [
                'success' => false,
                'error' => 'حدث خطأ أثناء معالجة طلب جواز السفر: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * توليد رقم جواز من 8 أرقام مع فحص التفرد،
     * بما يتوافق مع نموذج إدخال الجواز في لوحة الإدارة.
     */
    private function generatePassportNumber(): string
    {
        do {
            $number = (string) random_int(10000000, 99999999);
        } while (
            Passport::withTrashed()
                ->where('passport_number', $number)
                ->exists()
        );

        return $number;
    }
}
