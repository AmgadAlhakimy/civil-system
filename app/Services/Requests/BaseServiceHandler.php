<?php

namespace App\Services\Requests;

use App\Models\Citizen;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Log;

abstract class BaseServiceHandler implements ServiceRequestHandler
{
    protected function findOrCreateCitizen(ServiceRequest $request): ?Citizen
    {
        // If the request was linked to a citizen when it arrived, always reuse that record.
        if ($request->citizen_id) {
            $linkedCitizen = Citizen::query()->find($request->citizen_id);
            if ($linkedCitizen) {
                return $linkedCitizen;
            }
        }

        $data = $request->data ?? [];

        if (is_string($data)) {
            $data = json_decode($data, true) ?: [];
        }

        // Prefer the documents column because it is the authoritative upload record.
        $requestDocuments = $request->documents ?? [];

        if (is_string($requestDocuments)) {
            $requestDocuments = json_decode($requestDocuments, true) ?: [];
        }

        if (is_array($requestDocuments) && !empty($requestDocuments)) {
            $data['documents'] = $requestDocuments;
        } elseif (empty($data['documents']) || !is_array($data['documents'])) {
            $data['documents'] = [];
        }

        $isIdentityCard = $request->service_key === 'new_id_card';

        // Match only when the full name and phone both match.
        $citizen = $this->findCitizenByNameAndPhone($data);

        if ($citizen) {
            // Never reset an existing citizen's activation or verification state
            // just because a new service request was submitted.
            return $citizen;
        }

        return $this->createCitizen($data, $isIdentityCard);
    }

    /**
     * Find an existing citizen only when the full name and phone match.
     */
    protected function findCitizenByNameAndPhone(array $data): ?Citizen
    {
        $firstName = $data['firstName']
            ?? $data['firstNameAr']
            ?? $data['newbornFirstName']
            ?? $data['deceasedFirstName']
            ?? null;

        $fatherName = $data['fatherName']
            ?? $data['fatherNameAr']
            ?? $data['newbornFatherName']
            ?? $data['deceasedFatherName']
            ?? null;

        $middleName = $data['grandfatherName']
            ?? $data['grandfatherNameAr']
            ?? $data['newbornGrandfatherName']
            ?? $data['deceasedGrandfatherName']
            ?? null;

        $lastName = $data['familyName']
            ?? $data['familyNameAr']
            ?? $data['newbornFamilyName']
            ?? $data['deceasedFamilyName']
            ?? null;

        $phone = $data['phone']
            ?? $data['fatherPhone']
            ?? $data['applicantPhone']
            ?? null;

        if (
            empty($firstName) ||
            empty($fatherName) ||
            empty($middleName) ||
            empty($lastName) ||
            empty($phone)
        ) {
            return null;
        }

        $normalizeName = function ($value): string {
            $value = trim((string) $value);
            $value = preg_replace('/\s+/u', ' ', $value);

            return mb_strtolower($value);
        };

        $normalizePhone = function ($value): string {
            $value = strtr((string) $value, [
                '٠' => '0',
                '١' => '1',
                '٢' => '2',
                '٣' => '3',
                '٤' => '4',
                '٥' => '5',
                '٦' => '6',
                '٧' => '7',
                '٨' => '8',
                '٩' => '9',
                '۰' => '0',
                '۱' => '1',
                '۲' => '2',
                '۳' => '3',
                '۴' => '4',
                '۵' => '5',
                '۶' => '6',
                '۷' => '7',
                '۸' => '8',
                '۹' => '9',
            ]);

            return preg_replace('/\D/', '', $value);
        };

        $phone = $normalizePhone($phone);

        if ($phone === '') {
            return null;
        }

        // Search by the four name fields, then compare normalized phone.
        $citizens = Citizen::query()
            ->where('first_name', $firstName)
            ->where('father_name', $fatherName)
            ->where('middle_name', $middleName)
            ->where('last_name', $lastName)
            ->get();

        foreach ($citizens as $citizen) {
            $sameName =
                $normalizeName($citizen->first_name) === $normalizeName($firstName) &&
                $normalizeName($citizen->father_name) === $normalizeName($fatherName) &&
                $normalizeName($citizen->middle_name) === $normalizeName($middleName) &&
                $normalizeName($citizen->last_name) === $normalizeName($lastName);

            $samePhone =
                $normalizePhone($citizen->phone) === $phone;

            if ($sameName && $samePhone) {
                return $citizen;
            }
        }

        return null;
    }

    /**
     * Keep the citizen pending during the initial identity-card review,
     * and copy the uploaded personal photo path into citizens.photo.
     */
    protected function prepareCitizenForIdentityCard(
        Citizen $citizen,
        array $data
    ): Citizen {
        $updates = [];

        $photoPath = $this->extractPersonalPhotoPath($data);
        if ($photoPath && empty($citizen->photo)) {
            $updates['photo'] = $photoPath;
        }

        $bloodType = $data['blood_type'] ?? $data['bloodType'] ?? null;
        if (!empty($bloodType) && empty($citizen->blood_type)) {
            $updates['blood_type'] = $bloodType;
        }

        if ($updates) {
            $citizen->update($updates);
        }

        return $citizen->fresh();
    }

    /**
     * Return the relative public-storage path of the citizen's uploaded photo.
     */
    protected function extractPersonalPhotoPath(array $data): ?string
    {
        $documents = $data['documents'] ?? [];

        if (is_string($documents)) {
            $documents = json_decode($documents, true) ?: [];
        }

        if (!is_array($documents)) {
            return null;
        }

        foreach (['personal_photo_one', 'personal_photo_two', 'personal_photo', 'passport_photo', 'photo', 'baby_photo'] as $key) {
            $document = $documents[$key] ?? null;

            $path = is_array($document)
                ? ($document['path'] ?? null)
                : (is_string($document) ? $document : null);

            if (is_string($path) && trim($path) !== '') {
                return ltrim(str_replace('\\', '/', trim($path)), '/');
            }
        }

        return null;
    }

    protected function findExistingCitizen(ServiceRequest $request): ?Citizen
    {
        $data = $request->data ?? [];

        if (is_string($data)) {
            $data = json_decode($data, true) ?: [];
        }

        return $this->findCitizenByNameAndPhone($data);
    }

    protected function createCitizen(
        array $data,
        bool $forIdentityCard = false
    ): ?Citizen {
        try {
            // Collect name parts from known keys.
            $firstName = $data['firstName']
                ?? $data['firstNameAr']
                ?? $data['newbornFirstName']
                ?? $data['deceasedFirstName']
                ?? null;

            $fatherName = $data['fatherName']
                ?? $data['fatherNameAr']
                ?? $data['newbornFatherName']
                ?? $data['deceasedFatherName']
                ?? null;

            $middleName = $data['grandfatherName']
                ?? $data['grandfatherNameAr']
                ?? $data['newbornGrandfatherName']
                ?? $data['deceasedGrandfatherName']
                ?? null;

            $lastName = $data['familyName']
                ?? $data['familyNameAr']
                ?? $data['newbornFamilyName']
                ?? $data['deceasedFamilyName']
                ?? null;

            // Fallback: split fatherFullName if firstName is missing.
            if (!$firstName && !empty($data['fatherFullName'])) {
                $parts = preg_split('/\s+/', trim($data['fatherFullName']));
                $parts = array_values(array_filter(
                    $parts,
                    fn ($part) => trim($part) !== ''
                ));

                $firstName = $firstName ?? ($parts[0] ?? null);
                $fatherName = $fatherName ?? ($parts[1] ?? null);
                $middleName = $middleName ?? ($parts[2] ?? null);
                $lastName = $lastName ?? (
                    $parts[3] ?? (
                        count($parts) > 1 ? end($parts) : null
                    )
                );
            }

            // Fallback when fatherFullName exists but no firstName was found.
            if (!$firstName && !empty($data['fatherFullName'])) {
                $firstName = $data['fatherFullName'];
            }

            if (!$firstName) {
                Log::warning('No first name found in data', $data);
                return null;
            }

            return Citizen::create([
                'first_name' => $this->truncate($firstName, 50),
                'father_name' => $this->truncate($fatherName, 50),
                'middle_name' => $this->truncate($middleName, 50),
                'last_name' => $this->truncate($lastName, 50),

                'mother_name' => $this->truncate(
                    $data['motherFullName']
                        ?? $data['motherName']
                        ?? $data['newbornMotherName']
                        ?? null,
                    50
                ),

                'birth_date' => $this->parseDate(
                    $data['birthDate'] ?? null
                ),

                'birth_place' => $this->truncate(
                    $data['birthPlace']
                        ?? $data['birthArea']
                        ?? $data['birthGovernorateName']
                        ?? null,
                    50
                ),

                'gender' => $this->parseGender(
                    $data['gender'] ?? null
                ),

                'marital_status' => $this->parseMaritalStatus(
                    $data['maritalStatus'] ?? null
                ),

                'address' => $this->buildAddress($data) ?? 'غير محدد',

                'phone' => $this->truncate(
                    $data['phone']
                        ?? $data['fatherPhone']
                        ?? $data['applicantPhone']
                        ?? null,
                    20
                ),

                'email' => $data['email'] ?? null,
                'occupation' => $data['job'] ?? $data['occupation'] ?? null,
                'blood_type' => $data['blood_type'] ?? $data['bloodType'] ?? null,

                'photo' => $this->extractPersonalPhotoPath($data),

                // Citizens created from service requests are never activated automatically.
                'is_active' => false,
                'verification_status' => 'pending',
                'verified_at' => null,
                'verified_by' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to create citizen', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'data' => $data,
            ]);

            return null;
        }
    }

    /**
     * Synchronize only the personal fields explicitly supplied by the request.
     * This deliberately does not touch activation, verification, photo,
     * fingerprints, blood type, or other independently reviewed fields.
     */
    protected function syncCitizenFromRequest(
        Citizen $citizen,
        ServiceRequest $request,
        array $overrides = []
    ): bool {
        // The approval workflow may hold an older model instance; always read
        // the latest resubmitted payload from the database.
        $request->refresh();

        $data = $request->data ?? [];

        if (is_string($data)) {
            $data = json_decode($data, true) ?: [];
        }

        if (!is_array($data)) {
            $data = (array) $data;
        }

        $data = array_merge($data, $overrides);

        // fatherPhone is the contact value stored on the newborn citizen in the
        // current birth-request design. For other services, never copy it
        // automatically into a different person's phone field.
        $serviceKey = strtolower(trim((string) $request->service_key));
        if (
            empty($data['phone']) &&
            in_array($serviceKey, [
                'birth_certificate',
                'issue_birth_certificate',
                'family_card',
                'issue_family_card',
                'renew_family_card',
                'family_card_renewal',
            ], true) &&
            !empty($data['fatherPhone'])
        ) {
            $data['phone'] = $data['fatherPhone'];
        }

        return $this->updateCitizen($citizen, $data);
    }

    protected function updateCitizen(Citizen $citizen, array $data): bool
    {
        // Family-card requests store the head's name in one field.
        if (
            empty($data['firstName']) &&
            empty($data['firstNameAr']) &&
            !empty($data['fatherFullName'])
        ) {
            $parts = preg_split('/\s+/u', trim((string) $data['fatherFullName']));
            $parts = array_values(array_filter($parts, fn ($part) => trim($part) !== ''));

            $data['firstName'] = $parts[0] ?? null;
            $data['fatherName'] = $parts[1] ?? null;
            $data['grandfatherName'] = $parts[2] ?? null;
            $data['familyName'] = isset($parts[3])
                ? implode(' ', array_slice($parts, 3))
                : null;
        }

        $aliases = [
            'first_name' => ['firstName', 'firstNameAr', 'newbornFirstName', 'deceasedFirstName'],
            'father_name' => ['fatherName', 'fatherNameAr', 'newbornFatherName', 'deceasedFatherName'],
            'middle_name' => ['grandfatherName', 'grandfatherNameAr', 'newbornGrandfatherName', 'deceasedGrandfatherName'],
            'last_name' => ['familyName', 'familyNameAr', 'newbornFamilyName', 'deceasedFamilyName'],
            'mother_name' => ['motherFullName', 'motherName', 'newbornMotherName'],
            'first_name_en' => ['firstNameEn'],
            'father_name_en' => ['fatherNameEn'],
            'middle_name_en' => ['grandfatherNameEn'],
            'last_name_en' => ['familyNameEn'],
            'birth_place' => ['birthPlace', 'birthPlaceAr', 'birthArea', 'birthGovernorateName'],
            'birth_place_en' => ['birthPlaceEn'],
            'phone' => ['phone', 'deceasedPhone'],
            'email' => ['email'],
            'occupation' => ['occupation', 'job'],
            'occupation_en' => ['occupationEn', 'jobEn'],
        ];

        $updates = [];

        foreach ($aliases as $column => $keys) {
            foreach ($keys as $key) {
                if (!array_key_exists($key, $data) || $data[$key] === null) {
                    continue;
                }

                $value = trim((string) $data[$key]);
                if ($value !== '') {
                    $maxLength = match ($column) {
                        'first_name', 'father_name', 'middle_name', 'last_name',
                        'mother_name', 'first_name_en', 'father_name_en',
                        'middle_name_en', 'last_name_en', 'birth_place',
                        'birth_place_en' => 50,
                        'phone' => 20,
                        'email' => 100,
                        'occupation', 'occupation_en' => 100,
                        default => 255,
                    };

                    $updates[$column] = mb_substr($value, 0, $maxLength);
                    break;
                }
            }
        }

        if (!empty($data['birthDate'])) {
            try {
                $updates['birth_date'] = \Carbon\Carbon::parse($data['birthDate'])->toDateString();
            } catch (\Throwable $e) {
                Log::warning('Invalid birthDate while syncing citizen; existing value kept', [
                    'citizen_id' => $citizen->id,
                    'birth_date' => $data['birthDate'],
                ]);
            }
        }

        if (!empty($data['gender'])) {
            $updates['gender'] = $this->parseGender($data['gender']);
        }

        if (!empty($data['maritalStatus'])) {
            $updates['marital_status'] = $this->parseMaritalStatus($data['maritalStatus']);
        }

        $address = $this->buildAddress($data);
        if ($address !== null && trim($address) !== '') {
            $updates['address'] = $address;
        }

        if (empty($updates)) {
            return true;
        }

        try {
            $citizen->fill($updates);

            if ($citizen->isDirty()) {
                $citizen->save();
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Failed to sync citizen from resubmitted service request', [
                'error' => $e->getMessage(),
                'citizen_id' => $citizen->id,
                'request_data_keys' => array_keys($data),
            ]);

            throw $e;
        }
    }

    protected function buildAddress(array $data): ?string
    {
        $parts = array_filter([
            $data['residenceGovernorateName']
                ?? $data['birthGovernorateName']
                ?? null,

            $data['residenceDistrictName']
                ?? $data['birthDistrictName']
                ?? null,

            $data['area']
                ?? $data['residenceArea']
                ?? $data['birthArea']
                ?? null,

            $data['village']
                ?? $data['residenceVillage']
                ?? $data['birthVillage']
                ?? null,

            $data['addressDetails'] ?? null,
        ]);

        return empty($parts) ? null : implode(' - ', $parts);
    }

    // Helpers — protected (for use by subclasses).

    protected function truncate(?string $value, int $length): string
    {
        $value = trim($value ?? '');

        if ($value === '') {
            return 'غير محدد';
        }

        return mb_substr($value, 0, $length);
    }

    protected function parseDate($value): string
    {
        if (empty($value)) {
            return now()->subYears(30)->toDateString();
        }

        try {
            if ($value instanceof \DateTimeInterface) {
                return $value->format('Y-m-d');
            }

            return \Carbon\Carbon::parse($value)->toDateString();
        } catch (\Throwable $e) {
            return now()->subYears(30)->toDateString();
        }
    }

    protected function parseGender($value): string
    {
        $normalized = mb_strtolower(trim((string) $value));

        return match ($normalized) {
            'أنثى', 'female', 'f', 'أنثي' => 'female',
            'ذكر', 'male', 'm' => 'male',
            default => 'male',
        };
    }

    protected function parseMaritalStatus($value): string
    {
        $normalized = mb_strtolower(trim((string) $value));

        return match ($normalized) {
            'متزوج', 'married' => 'married',
            'مطلق', 'divorced' => 'divorced',
            'أرمل', 'widowed' => 'widowed',
            'أعزب', 'single' => 'single',
            default => 'single',
        };
    }
}
