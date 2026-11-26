<?php

namespace App\Services\Requests;

use App\Models\BirthCertificate;
use App\Models\Branch;
use App\Models\Citizen;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class BirthCertificateHandler extends BaseServiceHandler
{
    public function getServiceTable(): string
    {
        return 'birth_certificates';
    }

    public function approve(ServiceRequest $request, User $reviewer): array
    {
        try {
            return DB::transaction(function () use ($request, $reviewer) {
                // Lock the request to prevent simultaneous duplicate approvals.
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

                // Branch remains required for certificate approval.
                $branchId = $request->branch_id ?? ($data['branchId'] ?? null);

                if (!$branchId || !Branch::whereKey($branchId)->exists()) {
                    throw new RuntimeException('فرع إصدار الشهادة غير محدد أو غير صحيح.');
                }

                // Validate newborn data.
                $firstName = trim((string) ($data['newbornFirstName'] ?? ''));
                $fatherName = trim((string) ($data['newbornFatherName'] ?? ''));
                $grandfatherName = trim((string) ($data['newbornGrandfatherName'] ?? ''));
                $familyName = trim((string) ($data['newbornFamilyName'] ?? ''));
                $motherName = trim((string) ($data['motherFullName'] ?? ''));
                $fatherPhone = trim((string) ($data['fatherPhone'] ?? ''));

                if ($firstName === '' || $fatherName === '' || $grandfatherName === '' || $familyName === '') {
                    throw new RuntimeException('بيانات اسم المولود غير مكتملة.');
                }

                $birthDate = $this->parseDate($data['birthDate'] ?? null);
                $gender = $this->parseGender($data['gender'] ?? null);

                $birthPlace = trim((string) (
                    $data['birthArea']
                    ?? $data['birthVillage']
                    ?? $data['birthDistrictName']
                    ?? ''
                ));

                $address = $this->buildAddress($data);

                if ($birthPlace === '' || !$address || $fatherPhone === '') {
                    throw new RuntimeException('مكان الميلاد أو العنوان أو رقم الهاتف غير مكتمل.');
                }

                // Parent links are optional: link only when matching citizens exist.
                $father = null;
                $fatherNationalId = trim((string) ($data['fatherNationalId'] ?? ''));

                if ($fatherNationalId !== '') {
                    $father = Citizen::whereHas('identityCards', function ($query) use ($fatherNationalId) {
                        $query->where('national_id', $fatherNationalId);
                    })->first();
                }

                $mother = null;
                $motherNationalId = trim((string) ($data['motherNationalId'] ?? ''));

                if ($motherNationalId !== '') {
                    $mother = Citizen::whereHas('identityCards', function ($query) use ($motherNationalId) {
                        $query->where('national_id', $motherNationalId);
                    })->first();
                }

                // Do not create or reuse a Citizen record for either parent.
                // Preserve the names entered on the application separately below.
                $newborn = $request->citizen_id
                    ? Citizen::find($request->citizen_id)
                    : null;

                if (!$newborn) {
                    $newborn = Citizen::create([
                        'first_name' => $this->truncate($firstName, 50),
                        'father_name' => $this->truncate($fatherName, 50),
                        'middle_name' => $this->truncate($grandfatherName, 50),
                        'last_name' => $this->truncate($familyName, 50),
                        'mother_name' => $this->truncate($motherName, 50),
                        'birth_date' => $birthDate,
                        'birth_place' => $this->truncate($birthPlace, 50),
                        'gender' => $gender,
                        'marital_status' => 'single',
                        'address' => $address,
                        'phone' => $this->truncate($fatherPhone, 20),
                        'is_active' => true,
                        'verification_status' => 'approved',
                        'verified_at' => now(),
                        'verified_by' => $reviewer->id,
                    ]);
                }

                // fatherFullName must be a distinct full-name field from the Flutter form.
                $fatherFullName = trim((string) (
                    $data['fatherFullName'] ?? $data['fatherName'] ?? ''
                ));

                $parentFields = [
                    'father_id' => $father?->id,
                    'mother_id' => $mother?->id,
                    'father_full_name' => $fatherFullName !== ''
                        ? mb_substr($fatherFullName, 0, 150)
                        : null,
                    'mother_full_name' => $motherName !== ''
                        ? mb_substr($motherName, 0, 150)
                        : null,
                ];

                // Update an existing certificate's parent data on retry,
                // otherwise create the certificate for this newborn.
                $certificate = BirthCertificate::where('child_id', $newborn->id)->first();

                if ($certificate) {
                    $certificate->update($parentFields);
                } else {
                    $certificate = BirthCertificate::create(array_merge($parentFields, [
                        'child_id' => $newborn->id,
                        'certificate_number' => $this->generateCertificateNumber(),
                        'branch_id' => $branchId,
                        'issue_date' => now(),
                        'status' => 'approved',
                        'issued_by' => $reviewer->id,
                        'approved_by' => $reviewer->id,
                        'approved_at' => now(),
                    ]));
                }

                $request->update([
                    'citizen_id' => $newborn->id,
                ]);

                return [
                    'success' => true,
                    'citizen_id' => $newborn->id,
                    'service_record_id' => $certificate->id,
                ];
            });
        } catch (\Throwable $e) {
            Log::error('BirthCertificateHandler failed', [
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

    private function generateCertificateNumber(): string
    {
        do {
            $number = 'BC' . now()->format('Ymd') . Str::upper(Str::random(8));
        } while (BirthCertificate::where('certificate_number', $number)->exists());

        return $number;
    }
}
