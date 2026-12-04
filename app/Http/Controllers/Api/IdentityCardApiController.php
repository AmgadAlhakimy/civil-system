<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IdentityCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class IdentityCardApiController extends Controller
{
    // ═══════════════════════════════════════════════════════════
    // جلب بطاقات المستخدم
    // ═══════════════════════════════════════════════════════════
    public function index(Request $request)
    {
        $cards = IdentityCard::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $cards,
        ]);
    }

    // ═══════════════════════════════════════════════════════════
    // إنشاء طلب بطاقة جديدة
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

        $requestNumber = 'ID-' . now()->format('Ymd') . '-' . rand(1000, 9999);

        try {
            $card = IdentityCard::create([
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


    /**
     * البحث عن البطاقة الشخصية برقمها وجلب بيانات المواطن المرتبط بها.
     * يستخدم هذا المسار في نموذج تجديد البطاقة لتعبئة الاسم ورقم الهاتف.
     */
    public function lookupByNationalId(string $nationalId)
    {
        $nationalId = trim($nationalId);

        if (! preg_match('/^[0-9]{11}$/', $nationalId)) {
            return response()->json([
                'status' => 'error',
                'message' => 'رقم البطاقة يجب أن يتكون من 11 رقماً',
            ], 422);
        }

        $card = IdentityCard::query()
            ->with('citizen')
            ->where('national_id', $nationalId)
            ->latest()
            ->first();

        if (! $card) {
            return response()->json([
                'status' => 'error',
                'message' => 'لا توجد بطاقة بهذا الرقم',
            ], 404);
        }

        if (! $card->citizen) {
            return response()->json([
                'status' => 'error',
                'message' => 'البطاقة غير مرتبطة بسجل مواطن',
            ], 404);
        }

        $citizen = $card->citizen;

        return response()->json([
            'status' => 'success',
            'data' => [
                'card_number' => $card->national_id,
                'card_status' => $card->status,
                'citizen' => [
                    'id' => $citizen->id,
                    'full_name' => trim(implode(' ', array_filter([
                        $citizen->first_name,
                        $citizen->father_name,
                        $citizen->middle_name,
                        $citizen->last_name,
                    ]))),
                    'first_name' => $citizen->first_name,
                    'father_name' => $citizen->father_name,
                    'middle_name' => $citizen->middle_name,
                    'last_name' => $citizen->last_name,
                    'phone' => $citizen->phone,
                    'birth_date' => $citizen->birth_date?->format('Y-m-d'),
                    'birth_place' => $citizen->birth_place,
                    'address' => $citizen->address,
                    'gender' => $citizen->gender,
                ],
            ],
        ]);
    }

    // ═══════════════════════════════════════════════════════════
    // جلب طلب واحد
    // ═══════════════════════════════════════════════════════════
    public function show(Request $request, $id)
    {
        $card = IdentityCard::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$card) {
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