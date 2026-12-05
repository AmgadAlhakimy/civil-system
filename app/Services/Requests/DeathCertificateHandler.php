<?php

namespace App\Services\Requests;

use App\Models\DeathCertificate;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
                $data = $request->data ?? [];
                if (is_string($data)) {
                    $data = json_decode($data, true) ?: [];
                }
                if (!is_array($data)) {
                    $data = (array) $data;
                }

                // Reuse the deceased citizen linked at request submission.
                $deceased = $this->findOrCreateCitizen($request);
                if (!$deceased) {
                    throw new \RuntimeException('تعذر العثور على سجل المتوفى أو إنشاؤه');
                }

                // Sync the deceased's edited name and address without changing verification state.
                $this->syncCitizenFromRequest($deceased, $request);

                $existing = DeathCertificate::query()
                    ->where('deceased_id', $deceased->id)
                    ->whereNotIn('status', ['rejected', 'cancelled'])
                    ->first();

                if ($existing) {
                    $request->update(['citizen_id' => $deceased->id]);

                    return [
                        'success' => true,
                        'citizen_id' => $deceased->id,
                        'service_record_id' => $existing->id,
                        'message' => 'يوجد سجل شهادة وفاة لهذا المواطن بالفعل',
                    ];
                }

                $placeOfDeath = $data['deathArea']
                    ?? $data['deathPlace']
                    ?? $data['deathVillage']
                    ?? 'غير محدد';

                $certificate = DeathCertificate::create([
                    'deceased_id' => $deceased->id,
                    'death_date' => $this->parseDate($data['deathDate'] ?? null),
                    'cause_of_death' => mb_substr(
                        trim((string) ($data['deathCase'] ?? 'غير محدد')),
                        0,
                        200
                    ),
                    'place_of_death' => mb_substr(
                        trim((string) $placeOfDeath) ?: 'غير محدد',
                        0,
                        100
                    ),
                    'certificate_number' => $this->generateCertificateNumber(),
                    'issue_date' => null,
                    'status' => 'pending',
                    'issued_by' => $reviewer->id,
                    'approved_by' => null,
                    'approved_at' => null,
                ]);

                // Do not activate/deactivate citizens as a side effect of request processing.
                $request->update(['citizen_id' => $deceased->id]);

                return [
                    'success' => true,
                    'citizen_id' => $deceased->id,
                    'service_record_id' => $certificate->id,
                    'service_status' => 'pending',
                ];
            });
        } catch (\Throwable $e) {
            Log::error('DeathCertificateHandler failed', [
                'error' => $e->getMessage(),
                'request_id' => $request->id,
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    private function generateCertificateNumber(): string
    {
        do {
            $number = 'DC' . now()->format('Ymd')
                . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (DeathCertificate::withTrashed()
            ->where('certificate_number', $number)
            ->exists());

        return $number;
    }
}
