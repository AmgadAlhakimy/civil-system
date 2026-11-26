<?php

namespace App\Services\Requests;

use App\Models\FamilyCard;
use App\Models\FamilyMember;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FamilyCardHandler extends BaseServiceHandler
{
    public function getServiceTable(): string
    {
        return 'family_cards';
    }

    /**
     * اعتماد طلب البطاقة العائلية.
     * يتم اعتماد المواطن فقط، وتبقى البطاقة pending
     * حتى اعتمادها من صفحة سجل البطاقة.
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

                // التحقق من الفرع قبل إنشاء السجلات.
                if (empty($request->branch_id)) {
                    return [
                        'success' => false,
                        'error' => 'يجب تحديد فرع إصدار البطاقة العائلية',
                    ];
                }

                // ==========================================
                // 1. تجهيز بيانات رب الأسرة
                // ==========================================

                $headFullName = trim(
                    (string) ($data['fatherFullName'] ?? '')
                );

                $headPhone = $data['fatherPhone']
                    ?? $data['phone']
                    ?? null;

                if ($headFullName === '' || empty($headPhone)) {
                    return [
                        'success' => false,
                        'error' => 'اسم رب الأسرة ورقم هاتفه مطلوبان',
                    ];
                }

                $headNameParts = $this->splitFullName($headFullName);

                $headData = [
                    'firstName' => $headNameParts[0] ?? null,
                    'fatherName' => $headNameParts[1] ?? null,
                    'grandfatherName' => $headNameParts[2] ?? null,
                    'familyName' => $headNameParts[3] ?? null,
                    'phone' => $headPhone,
                ];

                // ==========================================
                // 2. البحث عن رب الأسرة
                // ==========================================

                $head = $this->findCitizenByNameAndPhone($headData);

                if (!$head) {
                    $head = $this->createCitizen([
                        'firstName' => $headNameParts[0] ?? null,
                        'fatherName' => $headNameParts[1] ?? null,
                        'grandfatherName' => $headNameParts[2] ?? null,
                        'familyName' => $headNameParts[3] ?? null,
                        'phone' => $headPhone,
                        'area' => $data['area'] ?? null,
                        'village' => $data['village'] ?? null,
                        'residenceGovernorateName' =>
                            $data['residenceGovernorateName'] ?? null,
                        'residenceDistrictName' =>
                            $data['residenceDistrictName'] ?? null,
                    ]);
                }

                if (!$head) {
                    throw new \RuntimeException(
                        'تعذر إنشاء سجل رب الأسرة'
                    );
                }

                // اعتماد المواطن مستقلاً عن اعتماد البطاقة.
                $head->update([
                    'verification_status' => 'approved',
                    'is_active' => true,
                    'verified_at' => $head->verified_at ?? now(),
                    'verified_by' => $head->verified_by ?? $reviewer->id,
                ]);

                // ==========================================
                // 3. إنشاء البطاقة بحالة انتظار
                // ==========================================

                $card = FamilyCard::create([
                    'head_id' => $head->id,
                    'branch_id' => $request->branch_id,

                    // يحدد تاريخ الإصدار عند الاعتماد النهائي.
                    'issue_date' => null,
                    'expiry_date' => null,

                    'status' => 'pending',

                    // رقم البطاقة يتولد تلقائياً في FamilyCard Model.
                    'issued_by' => $reviewer->id,

                    // لم يتم اعتماد البطاقة بعد.
                    'approved_by' => null,
                    'approved_at' => null,
                ]);

                // ==========================================
                // 4. إضافة أفراد الأسرة
                // ==========================================

                $members = $data['familyMembers'] ?? [];

                if (!is_array($members)) {
                    $members = [];
                }

                $membersCount = 0;

                foreach ($members as $memberData) {

                    if (!is_array($memberData)) {
                        continue;
                    }

                    $fullName = trim(
                        (string) ($memberData['fullName'] ?? '')
                    );

                    if ($fullName === '') {
                        continue;
                    }

                    $memberNameParts = $this->splitFullName(
                        $fullName
                    );

                    $memberPhone = $memberData['phone']
                        ?? $memberData['memberPhone']
                        ?? null;

                    $memberSearchData = [
                        'firstName' => $memberData['firstName']
                            ?? ($memberNameParts[0] ?? null),

                        'fatherName' => $memberData['fatherName']
                            ?? ($memberNameParts[1] ?? null),

                        'grandfatherName' => $memberData['grandfatherName']
                            ?? ($memberNameParts[2] ?? null),

                        'familyName' => $memberData['familyName']
                            ?? ($memberNameParts[3] ?? null),

                        'phone' => $memberPhone,
                    ];

                    $memberCitizen = null;

                    // لا نبحث عن عضو موجود إلا عند توفر
                    // الاسم الرباعي ورقم هاتفه معاً.
                    if (
                        !empty($memberPhone) &&
                        !empty($memberSearchData['firstName']) &&
                        !empty($memberSearchData['fatherName']) &&
                        !empty($memberSearchData['grandfatherName']) &&
                        !empty($memberSearchData['familyName'])
                    ) {
                        $memberCitizen = $this->findCitizenByNameAndPhone(
                            $memberSearchData
                        );
                    }

                    // عدم وجود تطابق كامل يعني إنشاء سجل جديد.
                    if (!$memberCitizen) {
                        $memberCitizen = $this->createCitizen([
                            'firstName' => $memberSearchData['firstName'],
                            'fatherName' => $memberSearchData['fatherName'],
                            'grandfatherName' => $memberSearchData['grandfatherName'],
                            'familyName' => $memberSearchData['familyName'],
                            'birthDate' => $memberData['birthDate'] ?? null,
                            'gender' => $memberData['gender'] ?? 'male',
                            'phone' => $memberPhone,
                        ]);
                    }

                    if (!$memberCitizen) {
                        Log::warning(
                            'FamilyCard: failed to create member',
                            [
                                'member_name' => $fullName,
                                'request_id' => $request->id,
                            ]
                        );

                        continue;
                    }

                    FamilyMember::create([
                        'family_card_id' => $card->id,
                        'citizen_id' => $memberCitizen->id,
                        'relationship' => $this->parseRelationship(
                            $memberData['relation'] ?? null
                        ),
                        'is_active' => true,
                        'added_by' => $reviewer->id,
                    ]);

                    $membersCount++;
                }

                // ==========================================
                // 5. ربط الطلب بالمواطن
                // ==========================================

                $request->update([
                    'citizen_id' => $head->id,
                ]);

                return [
                    'success' => true,
                    'citizen_id' => $head->id,
                    'service_record_id' => $card->id,
                    'card_number' => $card->card_number,
                    'members_added' => $membersCount,
                    'service_status' => 'pending',
                    'message' => 'تم حفظ البطاقة العائلية وهي بانتظار الاعتماد النهائي',
                ];
            });

        } catch (\Throwable $e) {

            Log::error('FamilyCardHandler failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request_id' => $request->id,
            ]);

            return [
                'success' => false,
                'error' => 'حدث خطأ أثناء معالجة البطاقة العائلية: '
                    . $e->getMessage(),
            ];
        }
    }

    /**
     * تقسيم الاسم الرباعي.
     */
    private function splitFullName(string $fullName): array
    {
        $parts = preg_split('/\s+/u', trim($fullName));

        return array_values(array_filter(
            $parts,
            fn ($part) => trim($part) !== ''
        ));
    }

    /**
     * تحويل العلاقة العربية والإنجليزية إلى قيم ENUM.
     */
    private function parseRelationship(?string $relation): string
    {
        $normalized = trim((string) $relation);

        return match ($normalized) {
            'ابن', 'ابنة', 'بنت', 'son', 'daughter', 'child' => 'child',
            'زوج', 'زوجة', 'spouse', 'husband', 'wife' => 'spouse',
            'أب', 'father' => 'father',
            'أم', 'mother' => 'mother',
            'أخ', 'brother' => 'brother',
            'أخت', 'sister' => 'sister',
            default => 'other',
        };
    }
}
