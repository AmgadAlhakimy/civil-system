<?php

namespace App\Services\Requests;

use App\Models\Citizen;
use App\Models\DeathCertificate;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
use RuntimeException;

class DeathCertificateHandler extends BaseServiceHandler
{
    public function getServiceTable(): string
    {
        return 'death_certificates';
    }

    public function approve(ServiceRequest $request, User $reviewer): array
    {
        try {
            return DB::transaction(function () use ($request, $reviewer) {

                // قفل الطلب لمنع الاعتماد المتزامن
                $request = ServiceRequest::whereKey($request->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $data = $request->data ?? [];

                if (is_string($data)) {
                    $data = json_decode($data, true) ?: [];
                }

                if (!is_array($data)) {
                    throw new RuntimeException('بيانات الطلب غير صحيحة.');
                }

                // التحقق من أسماء المتوفى
                $firstName = trim($data['deceasedFirstName'] ?? '');
                $fatherName = trim($data['deceasedFatherName'] ?? '');
                $grandfatherName = trim($data['deceasedGrandfatherName'] ?? '');
                $familyName = trim($data['deceasedFamilyName'] ?? '');

                if (
                    !$firstName ||
                    !$fatherName ||
                    !$grandfatherName ||
                    !$familyName
                ) {
                    throw new RuntimeException('اسم المتوفى غير مكتمل.');
                }

                // التحقق من تاريخ الوفاة
                try {
                    $deathDate = Carbon::parse(
                        $data['deathDate'] ?? null
                    )->toDateString();
                } catch (\Throwable $e) {
                    throw new RuntimeException('تاريخ الوفاة غير صحيح.');
                }

                // مكان الوفاة
                $placeOfDeath = trim((string) (
                    $data['deathArea']
                    ?? $data['deathPlace']
                    ?? $data['deathVillage']
                    ?? ''
                ));

                if ($placeOfDeath === '') {
                    throw new RuntimeException('مكان الوفاة غير محدد.');
                }

                // سبب الوفاة
                $causeOfDeath = trim((string) (
                    $data['deathCase'] ?? ''
                ));

                if ($causeOfDeath === '') {
                    throw new RuntimeException('سبب الوفاة غير محدد.');
                }

                // البحث عن المتوفى المرتبط بالطلب سابقاً
                $deceased = null;

                if ($request->citizen_id) {
                    $deceased = Citizen::find($request->citizen_id);
                }

                // البحث عن سجل موجود دون إنشاء سجل للأب أو الأم
                if (!$deceased) {
                    $deceased = $this->findExistingCitizen($request);
                }

                // إنشاء المتوفى فقط إذا لم يوجد سجل مطابق
                if (!$deceased) {

                    $birthDate = $this->parseDate(
                        $data['birthDate'] ?? null
                    );

                    $birthPlace = trim((string) (
                        $data['birthArea']
                        ?? $data['birthGovernorateName']
                        ?? ''
                    ));

                    $phone = trim((string) (
                        $data['phone'] ?? ''
                    ));

                    $address = $this->buildAddress($data);

                    if (!$birthPlace || !$phone || !$address) {
                        throw new RuntimeException(
                            'بيانات الميلاد أو الهاتف أو العنوان غير مكتملة.'
                        );
                    }

                    $deceased = Citizen::create([
                        'first_name' => $this->truncate($firstName, 50),
                        'father_name' => $this->truncate($fatherName, 50),
                        'middle_name' => $this->truncate($grandfatherName, 50),
                        'last_name' => $this->truncate($familyName, 50),

                        'mother_name' => $this->truncate(
                            $data['motherFullName'] ?? null,
                            50
                        ),

                        'birth_date' => $birthDate,
                        'birth_place' => $this->truncate($birthPlace, 50),
                        'gender' => $this->parseGender($data['gender'] ?? null),
                        'marital_status' => $this->parseMaritalStatus(
                            $data['maritalStatus'] ?? null
                        ),
                        'address' => $address,
                        'phone' => $this->truncate($phone, 20),

                        'is_active' => false,
                        'verification_status' => 'approved',
                        'verified_at' => now(),
                        'verified_by' => $reviewer->id,
                    ]);
                }

                // منع تكرار شهادة الوفاة
                $certificate = DeathCertificate::where(
                    'deceased_id',
                    $deceased->id
                )->first();

                if (!$certificate) {

                    $certificate = DeathCertificate::create([
                        'deceased_id' => $deceased->id,

                        'death_date' => $deathDate,

                        'cause_of_death' => mb_substr(
                            $causeOfDeath,
                            0,
                            200
                        ),

                        'place_of_death' => mb_substr(
                            $placeOfDeath,
                            0,
                            100
                        ),

                        'certificate_number' => $this->generateCertificateNumber(),

                        'issue_date' => now()->toDateString(),

                        'status' => 'approved',

                        'issued_by' => $reviewer->id,
                        'approved_by' => $reviewer->id,
                        'approved_at' => now(),
                    ]);
                }

                // تعطيل سجل المتوفى
                $deceased->update([
                    'is_active' => false,
                ]);

                // ربط الطلب بالمتوفى
                $request->update([
                    'citizen_id' => $deceased->id,
                ]);

                return [
                    'success' => true,
                    'citizen_id' => $deceased->id,
                    'service_record_id' => $certificate->id,
                ];
            });

        } catch (\Throwable $e) {

            Log::error('DeathCertificateHandler failed', [
                'request_id' => $request->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * توليد رقم شهادة وفاة فريد.
     */
    private function generateCertificateNumber(): string
    {
        do {
            $number = 'DC'
                . now()->format('Ymd')
                . Str::upper(Str::random(8));

        } while (
            DeathCertificate::where('certificate_number', $number)->exists()
        );

        return $number;
    }
}
