<?php

namespace App\Services\Requests;

use App\Models\BirthCertificate;
use App\Models\Citizen;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
                $data = $request->data ?? [];
                if (is_string($data)) {
                    $data = json_decode($data, true) ?: [];
                }

                // The newborn was created when the request arrived. Reuse it.
                $newborn = $request->citizen_id
                    ? Citizen::query()->find($request->citizen_id)
                    : null;

                if (! $newborn) {
                    $newborn = $this->findOrCreateCitizen($request);
                }

                if (! $newborn) {
                    throw new \RuntimeException('تعذر العثور على سجل المولود المرتبط بالطلب');
                }

                // Apply the latest resubmitted newborn details to the same citizen record.
                $this->syncCitizenFromRequest($newborn, $request);

                // Prevent duplicate birth certificates for the same request/newborn.
                $existingCertificate = BirthCertificate::query()
                    ->where('child_id', $newborn->id)
                    ->first();

                if ($existingCertificate) {
                    $request->update(['citizen_id' => $newborn->id]);

                    return [
                        'success' => true,
                        'citizen_id' => $newborn->id,
                        'service_record_id' => $existingCertificate->id,
                        'message' => 'شهادة الميلاد موجودة مسبقاً',
                    ];
                }

                $father = $this->findParentByNationalId($data['fatherNationalId'] ?? null);
                $mother = $this->findParentByNationalId($data['motherNationalId'] ?? null);

                $branchId = $request->branch_id ?? ($data['branchId'] ?? null);
                if (! $branchId) {
                    throw new \RuntimeException('رقم الفرع غير موجود في الطلب');
                }

                $certificateNumber = $this->generateCertificateNumber();

                $certificate = BirthCertificate::create([
                    'child_id' => $newborn->id,
                    'father_id' => $father?->id,
                    'mother_id' => $mother?->id,
                    'father_full_name' => $data['fatherFullName'] ?? null,
                    'mother_full_name' => $data['motherFullName'] ?? null,
                    'branch_id' => $branchId,
                    'certificate_number' => $certificateNumber,
                    'issue_date' => null,
                    'status' => 'pending',
                    'issued_by' => $reviewer->id,
                    'approved_by' => null,
                    'approved_at' => null,
                ]);

                $request->update(['citizen_id' => $newborn->id]);

                return [
                    'success' => true,
                    'citizen_id' => $newborn->id,
                    'service_record_id' => $certificate->id,
                ];
            });
        } catch (\Throwable $e) {
            Log::error('BirthCertificateHandler failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'service_request_id' => $request->id,
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    private function findParentByNationalId(?string $nationalId): ?Citizen
    {
        if (! $nationalId) {
            return null;
        }

        return Citizen::query()
            ->whereHas('identityCards', function ($query) use ($nationalId) {
                $query->where('national_id', $nationalId);
            })
            ->first();
    }

    private function generateCertificateNumber(): string
    {
        do {
            $number = 'BC' . now()->format('Ymd') . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (BirthCertificate::where('certificate_number', $number)->exists());

        return $number;
    }
}
