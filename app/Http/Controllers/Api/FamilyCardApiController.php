<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FamilyCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FamilyCardApiController extends Controller
{
    // ═══════════════════════════════════════════════════════════
    // جلب بطاقات المستخدم العائلية
    // ═══════════════════════════════════════════════════════════
    public function index(Request $request)
    {
        $cards = FamilyCard::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $cards,
        ]);
    }

    // ═══════════════════════════════════════════════════════════
    // البحث عن بطاقة عائلية برقمها لاستخدام بياناتها في التجديد
    // ═══════════════════════════════════════════════════════════
    public function lookupByCardNumber(string $cardNumber)
    {
        $cardNumber = trim($cardNumber);

        // يقبل رقم البطاقة المكوّن من 11 رقمًا سواء بدأ بصفر أو بأي رقم آخر.
        if (! preg_match('/^[0-9]{11}$/', $cardNumber)) {
            return response()->json([
                'status' => 'error',
                'message' => 'رقم البطاقة يجب أن يتكون من 11 رقمًا',
            ], 422);
        }

        $card = FamilyCard::with([
            'head.identityCards',
            'members.citizen.identityCards',
            'branch.governorate',
        ])->where('card_number', $cardNumber)->first();

        if (! $card || ! $card->head) {
            return response()->json([
                'status' => 'error',
                'message' => 'لم يتم العثور على بطاقة عائلية بهذا الرقم',
            ], 404);
        }

        $head = $card->head;
        $fatherIdentityCard = $head->identityCards
            ->sortByDesc('created_at')
            ->first();

        $motherMember = $card->members->firstWhere('relationship', 'mother');
        $mother = $motherMember?->citizen;
        $motherIdentityCard = $mother?->identityCards
            ?->sortByDesc('created_at')
            ->first();

        $familyMembers = $card->members
            ->filter(fn ($member) => ! in_array(
                $member->relationship,
                ['father', 'mother'],
                true
            ))
            ->map(function ($member) {
                $citizen = $member->citizen;

                if (! $citizen) {
                    return null;
                }

                $gender = $citizen->gender === 'male' ? 'ذكر' : 'أنثى';

                $relation = match ($member->relationship) {
                    'spouse' => $gender === 'أنثى' ? 'زوجة' : 'أخرى',
                    'child' => $gender === 'ذكر' ? 'ابن' : 'ابنة',
                    default => 'أخرى',
                };

                return [
                    'fullName' => trim(implode(' ', array_filter([
                        $citizen->first_name,
                        $citizen->father_name,
                        $citizen->middle_name,
                        $citizen->last_name,
                    ]))),
                    'gender' => $gender,
                    'birthDate' => $citizen->birth_date?->format('Y-m-d'),
                    'relation' => $relation,
                ];
            })
            ->filter()
            ->values();

        $branch = $card->branch;
        $governorate = $branch?->governorate;

        return response()->json([
            'status' => 'success',
            'data' => [
                'cardNumber' => $card->card_number,
                'status' => $card->status,
                'issueDate' => $card->issue_date?->format('Y-m-d'),
                'expiryDate' => $card->expiry_date?->format('Y-m-d'),

                'fatherFullName' => trim(implode(' ', array_filter([
                    $head->first_name,
                    $head->father_name,
                    $head->middle_name,
                    $head->last_name,
                ]))),
                'fatherNationalId' => $fatherIdentityCard?->national_id,
                'fatherPhone' => $head->phone,

                'motherFullName' => $mother
                    ? trim(implode(' ', array_filter([
                        $mother->first_name,
                        $mother->father_name,
                        $mother->middle_name,
                        $mother->last_name,
                    ])))
                    : $head->mother_name,
                'motherNationalId' => $motherIdentityCard?->national_id,

                'address' => $head->address,
                'branch' => $branch ? [
                    'id' => $branch->id,
                    'code' => $branch->code,
                    'name' => $branch->name,
                    'address' => $branch->address,
                    'phone' => $branch->phone,
                ] : null,
                'governorate' => $governorate ? [
                    'id' => $governorate->id,
                    'code' => $governorate->code,
                    'name_ar' => $governorate->name_ar,
                    'name_en' => $governorate->name_en,
                ] : null,

                'familyMembers' => $familyMembers,
            ],
        ]);
    }

    // ═══════════════════════════════════════════════════════════
    // إنشاء طلب بطاقة عائلية جديدة
    // ═══════════════════════════════════════════════════════════
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'request_type' => 'required|string',
            'title' => 'required|string',
            'amount' => 'nullable|numeric',
            'payment_method' => 'nullable|string',
            'payment_status' => 'nullable|string',
            'data' => 'nullable|array',
            'documents' => 'nullable|array',
        ], [
            'request_type.required' => 'نوع الطلب مطلوب',
            'title.required' => 'عنوان الطلب مطلوب',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        $requestNumber = 'FC-' . now()->format('Ymd') . '-' . rand(1000, 9999);

        try {
            $card = FamilyCard::create([
                'user_id' => $request->user()->id,
                'request_number' => $requestNumber,
                'request_type' => $request->request_type,
                'title' => $request->title,
                'status' => 'pending',
                'amount' => $request->amount ?? 0,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status ?? 'pending',
                'data' => json_encode($request->data ?? []),
                'documents' => json_encode($request->documents ?? []),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'تم إنشاء الطلب بنجاح',
                'data' => $card,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'تعذر إنشاء الطلب: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ═══════════════════════════════════════════════════════════
    // جلب بطاقة عائلية واحدة
    // ═══════════════════════════════════════════════════════════
    public function show(Request $request, $id)
    {
        $card = FamilyCard::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $card) {
            return response()->json([
                'status' => 'error',
                'message' => 'الطلب غير موجود',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $card,
        ]);
    }
}
