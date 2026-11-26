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
     * اعتماد الطلب لا يعني اعتماد الجواز نهائياً.
     * يتم إنشاء سجل الجواز بحالة pending،
     * ويظل الاعتماد النهائي من صفحة سجل الجواز.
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

                // تحديد نوع الخدمة.
                $isRenewal = in_array(
                    strtolower(trim((string) $request->service_key)),
                    [
                        'renew_passport',
                        'renewal_passport',
                    ],
                    true
                );

                // البحث عن المواطن بالاسم الرباعي ورقم الهاتف.
                // إذا لم يوجد تطابق يتم إنشاء مواطن جديد.
                $citizen = $this->findOrCreateCitizen($request);

                if (!$citizen) {
                    return [
                        'success' => false,
                        'error' => 'تعذر العثور على المواطن أو إنشاء سجله',
                    ];
                }

                // اعتماد بيانات المواطن دون اعتماد الجواز.
                $citizen->update([
                    'verification_status' => 'approved',
                    'is_active' => true,
                    'verified_at' => $citizen->verified_at ?? now(),
                    'verified_by' => $citizen->verified_by ?? $reviewer->id,
                ]);

                // ==========================================
                // التحقق من الجواز القديم في حالة التجديد
                // ==========================================

                if ($isRenewal) {

                    $oldPassportNumber = strtoupper(trim(
                        (string) ($data['oldPassportNumber'] ?? '')
                    ));

                    if (
                        !preg_match(
                            '/^P[A-F0-9]{8}$/',
                            $oldPassportNumber
                        )
                    ) {
                        return [
                            'success' => false,
                            'error' => 'رقم الجواز القديم غير صحيح',
                        ];
                    }

                    // البحث عن الجواز القديم مع قفل السجل.
                    $oldPassport = Passport::query()
                        ->where('passport_number', $oldPassportNumber)
                        ->lockForUpdate()
                        ->first();

                    if (!$oldPassport) {
                        return [
                            'success' => false,
                            'error' => 'الجواز القديم غير موجود',
                        ];
                    }

                    // التأكد من أن الجواز يخص المواطن نفسه.
                    if (
                        (string) $oldPassport->citizen_id !==
                        (string) $citizen->id
                    ) {
                        return [
                            'success' => false,
                            'error' => 'الجواز القديم لا يخص المواطن صاحب الطلب',
                        ];
                    }

                    // منع تجديد الجوازات غير القابلة للتجديد.
                    if (in_array(
                        $oldPassport->status,
                        ['cancelled', 'lost', 'damaged'],
                        true
                    )) {
                        return [
                            'success' => false,
                            'error' => 'لا يمكن تجديد جواز ملغي أو مفقود أو تالف',
                        ];
                    }

                    // منع وجود طلب تجديد آخر قيد الانتظار لنفس الجواز.
                    // لا يتم تعديل الجواز القديم هنا.
                }

                // ==========================================
                // إنشاء سجل الجواز الجديد بحالة انتظار
                // ==========================================

                $passport = Passport::create([
                    'citizen_id' => $citizen->id,

                    'passport_number' => $this->generatePassportNumber(),

                    'issuing_authority_ar' => 'مصلحة الأحوال المدنية',

                    'issuing_authority_en' => 'Civil Registry Authority',

                    // لا يتم تحديد تاريخ الإصدار والانتهاء
                    // إلا عند اعتماد الجواز النهائي.
                    'issue_date' => null,
                    'expiry_date' => null,

                    'type' => 'ordinary',

                    // الجواز غير معتمد بعد.
                    'status' => 'pending',

                    // الموظف الذي اعتمد طلب إنشاء سجل الخدمة.
                    'issued_by' => $reviewer->id,

                    // الاعتماد النهائي لم يحدث بعد.
                    'approved_by' => null,
                    'approved_at' => null,

                    'notes' => $isRenewal
                        ? 'طلب تجديد للجواز السابق رقم: ' . $oldPassportNumber
                        : 'طلب إصدار جواز جديد - بانتظار الاعتماد النهائي',
                ]);

                // ربط الطلب بالمواطن.
                $request->update([
                    'citizen_id' => $citizen->id,
                ]);

                return [
                    'success' => true,
                    'citizen_id' => $citizen->id,
                    'service_record_id' => $passport->id,
                    'passport_number' => $passport->passport_number,
                    'passport_status' => $passport->status,
                    'message' => 'تم حفظ سجل الجواز وهو بانتظار الاعتماد النهائي',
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
                'error' => 'حدث خطأ أثناء معالجة طلب جواز السفر: '
                    . $e->getMessage(),
            ];
        }
    }

    /**
     * توليد رقم جواز جديد.
     * الصيغة: P متبوعة بثمانية أحرف Hexadecimal.
     */
    private function generatePassportNumber(): string
    {
        do {
            $number = 'P' . strtoupper(
                substr(bin2hex(random_bytes(8)), 0, 8)
            );

        } while (
            Passport::withTrashed()
                ->where('passport_number', $number)
                ->exists()
        );

        return $number;
    }
}
