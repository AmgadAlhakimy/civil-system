<?php

namespace App\Services\Requests;

use App\Models\Citizen;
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

                if (empty($request->branch_id)) {
                    return [
                        'success' => false,
                        'error' => 'يجب تحديد فرع إصدار البطاقة العائلية',
                    ];
                }

                $isRenewal = in_array(
                    strtolower(trim((string) $request->service_key)),
                    ['renew_family_card', 'family_card_renewal'],
                    true
                );

                $oldFamilyCard = null;
                $head = null;

                // في التجديد: البطاقة القديمة هي المرجع الموثوق لرب الأسرة.
                // لا نفترض أن مقدم الطلب (citizen_id) هو رب الأسرة.
                if ($isRenewal) {
                    $oldCardNumber = trim((string) ($data['cardNumber'] ?? ''));

                    if ($oldCardNumber === '') {
                        throw new \RuntimeException('رقم البطاقة العائلية القديمة مطلوب للتجديد');
                    }

                    $oldFamilyCard = FamilyCard::query()
                        ->where('card_number', $oldCardNumber)
                        ->lockForUpdate()
                        ->first();

                    if (!$oldFamilyCard) {
                        throw new \RuntimeException('البطاقة العائلية القديمة غير موجودة');
                    }

                    // لا يعتمد التجديد على مقدم الطلب إطلاقاً.
                    // رب الأسرة يؤخذ حصراً من البطاقة القديمة.

                    $head = Citizen::query()->find($oldFamilyCard->head_id);

                    if (!$head) {
                        throw new \RuntimeException('تعذر العثور على رب الأسرة المرتبط بالبطاقة القديمة');
                    }

                    // لا نزامن بيانات مقدم الطلب مع بيانات رب الأسرة في طلب التجديد.
                    // كما لا نغيّر citizen_id للطلب؛ فهو يظل معرّف مقدم الطلب.
                } else {
                    // ==========================================
                    // إصدار بطاقة جديدة: السلوك السابق كما هو
                    // ==========================================
                    $headFullName = trim((string) ($data['fatherFullName'] ?? ''));
                    $headPhone = $data['fatherPhone'] ?? $data['phone'] ?? null;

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

                    $head = $request->citizen_id
                        ? Citizen::query()->find($request->citizen_id)
                        : null;

                    if (!$head) {
                        $head = $this->findCitizenByNameAndPhone($headData);
                    }

                    if (!$head) {
                        $head = $this->createCitizen([
                            'firstName' => $headNameParts[0] ?? null,
                            'fatherName' => $headNameParts[1] ?? null,
                            'grandfatherName' => $headNameParts[2] ?? null,
                            'familyName' => $headNameParts[3] ?? null,
                            'phone' => $headPhone,
                            'area' => $data['area'] ?? null,
                            'village' => $data['village'] ?? null,
                            'residenceGovernorateName' => $data['residenceGovernorateName'] ?? null,
                            'residenceDistrictName' => $data['residenceDistrictName'] ?? null,
                        ]);
                    }

                    if (!$head) {
                        throw new \RuntimeException('تعذر إنشاء سجل رب الأسرة');
                    }

                    $this->syncCitizenFromRequest($head, $request, [
                        'firstName' => $headNameParts[0] ?? null,
                        'fatherName' => $headNameParts[1] ?? null,
                        'grandfatherName' => $headNameParts[2] ?? null,
                        'familyName' => isset($headNameParts[3])
                            ? implode(' ', array_slice($headNameParts, 3))
                            : null,
                        'phone' => $headPhone,
                    ]);
                }

                // ==========================================
                // التجديد: تحديث سجل البطاقة القديمة نفسه
                // للحفاظ على رقمها، وتعطيلها حتى الاعتماد النهائي.
                // الإصدار لأول مرة: إنشاء سجل بطاقة جديد كالمعتاد.
                // ==========================================
                if ($isRenewal) {
                    $card = $oldFamilyCard;

                    $card->update([
                        'head_id' => $head->id,
                        'branch_id' => $request->branch_id,
                        'issue_date' => null,
                        'expiry_date' => null,
                        'status' => 'pending',
                        'issued_by' => $reviewer->id,
                        'approved_by' => null,
                        'approved_at' => null,
                        'notes' => trim(
                            (string) $oldFamilyCard->notes
                            . "\nطلب تجديد بتاريخ "
                            . now()->format('Y-m-d H:i:s')
                            . " - البطاقة بانتظار الاعتماد النهائي"
                        ),
                    ]);

                    // card_number لا يتم تغييره، ولا يتم إنشاء سجل جديد.
                } else {
                    $card = FamilyCard::create([
                        'head_id' => $head->id,
                        'branch_id' => $request->branch_id,
                        'issue_date' => null,
                        'expiry_date' => null,
                        'status' => 'pending',
                        'issued_by' => $reviewer->id,
                        'approved_by' => null,
                        'approved_at' => null,
                        'notes' => 'طلب إصدار بطاقة عائلية جديدة - بانتظار الاعتماد النهائي',
                    ]);
                }

                // ==========================================
                // إضافة أفراد الأسرة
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

                    $fullName = trim((string) ($memberData['fullName'] ?? ''));

                    if ($fullName === '') {
                        continue;
                    }

                    $memberNameParts = $this->splitFullName($fullName);
                    $memberPhone = $memberData['phone'] ?? $memberData['memberPhone'] ?? null;

                    $memberSearchData = [
                        'firstName' => $memberData['firstName'] ?? ($memberNameParts[0] ?? null),
                        'fatherName' => $memberData['fatherName'] ?? ($memberNameParts[1] ?? null),
                        'grandfatherName' => $memberData['grandfatherName'] ?? ($memberNameParts[2] ?? null),
                        'familyName' => $memberData['familyName'] ?? ($memberNameParts[3] ?? null),
                        'phone' => $memberPhone,
                    ];

                    $memberCitizen = null;

                    if (
                        !empty($memberPhone)
                        && !empty($memberSearchData['firstName'])
                        && !empty($memberSearchData['fatherName'])
                        && !empty($memberSearchData['grandfatherName'])
                        && !empty($memberSearchData['familyName'])
                    ) {
                        $memberCitizen = $this->findCitizenByNameAndPhone($memberSearchData);
                    }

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
                        Log::warning('FamilyCard: failed to create member', [
                            'member_name' => $fullName,
                            'request_id' => $request->id,
                        ]);
                        continue;
                    }

                    // في التجديد، لا نكرر عضوية موجودة مسبقاً على نفس البطاقة.
                    $existingMembership = $isRenewal
                        ? FamilyMember::query()
                            ->where('family_card_id', $card->id)
                            ->where('citizen_id', $memberCitizen->id)
                            ->exists()
                        : false;

                    if (!$existingMembership) {
                        FamilyMember::create([
                            'family_card_id' => $card->id,
                            'citizen_id' => $memberCitizen->id,
                            'relationship' => $this->parseRelationship($memberData['relation'] ?? null),
                            'is_active' => false,
                            'added_by' => $reviewer->id,
                        ]);

                        $membersCount++;
                    }
                }

                // في الإصدار الجديد فقط، اربط الطلب برب الأسرة كما كان سابقاً.
                // في التجديد نحافظ على citizen_id الأصلي لمقدم الطلب.
                if (!$isRenewal) {
                    $request->update(['citizen_id' => $head->id]);
                }

                return [
                    'success' => true,
                    'citizen_id' => $head->id,
                    'applicant_citizen_id' => $request->citizen_id,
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
                'error' => 'حدث خطأ أثناء معالجة البطاقة العائلية: ' . $e->getMessage(),
            ];
        }
    }

    /** تقسيم الاسم الرباعي. */
    private function splitFullName(string $fullName): array
    {
        $parts = preg_split('/\s+/u', trim($fullName));

        return array_values(array_filter(
            $parts,
            fn ($part) => trim($part) !== ''
        ));
    }

    /** تحويل العلاقة العربية والإنجليزية إلى قيم ENUM. */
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
