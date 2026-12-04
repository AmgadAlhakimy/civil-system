<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Passport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PassportApiController extends Controller
{
    // ═══════════════════════════════════════════════════════════
    // جلب جوازات المستخدم
    // ═══════════════════════════════════════════════════════════
    public function index(Request $request)
    {
        $passports = Passport::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $passports,
        ]);
    }

    // ═══════════════════════════════════════════════════════════
    // إنشاء طلب جواز جديد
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

        $requestNumber = 'PP-' . now()->format('Ymd') . '-' . rand(1000, 9999);

        try {
            $passport = Passport::create([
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
                'message' => 'تم إنشاء طلب الجواز بنجاح',
                'data' => $passport,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'تعذر إنشاء الطلب: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ═══════════════════════════════════════════════════════════
    // جلب جواز واحد
    // ═══════════════════════════════════════════════════════════
    public function show(Request $request, $id)
    {
        $passport = Passport::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$passport) {
            return response()->json([
                'status' => 'error',
                'message' => 'الطلب غير موجود',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $passport,
        ]);
    }

    /**
     * البحث عن جواز السفر برقم الجواز وجلب بيانات المواطن المرتبط به.
     * يستخدم في نموذج تجديد الجواز لتعبئة البيانات تلقائياً.
     */
    public function lookupByPassportNumber(string $passportNumber)
    {
        $passportNumber = strtoupper(trim($passportNumber));

        if (! preg_match('/^P[0-9A-F]{8}$/', $passportNumber)) {
            return response()->json([
                'status' => 'error',
                'message' => 'صيغة رقم الجواز غير صحيحة',
            ], 422);
        }

        $passport = Passport::query()
            ->with('citizen')
            ->where('passport_number', $passportNumber)
            ->first();

        if (! $passport) {
            return response()->json([
                'status' => 'error',
                'message' => 'لا يوجد جواز بهذا الرقم',
            ], 404);
        }

        if (! $passport->citizen) {
            return response()->json([
                'status' => 'error',
                'message' => 'الجواز غير مرتبط بسجل مواطن',
            ], 404);
        }

        $citizen = $passport->citizen;

        return response()->json([
            'status' => 'success',
            'data' => [
                'passport_number' => $passport->passport_number,
                'status' => $passport->status,
                'type' => $passport->type,
                'issue_date' => $passport->issue_date?->format('Y-m-d'),
                'expiry_date' => $passport->expiry_date?->format('Y-m-d'),
                'citizen' => [
                    'id' => $citizen->id,
                    'full_name_ar' => trim(implode(' ', array_filter([
                        $citizen->first_name,
                        $citizen->father_name,
                        $citizen->middle_name,
                        $citizen->last_name,
                    ]))),
                    'full_name_en' => trim(implode(' ', array_filter([
                        $citizen->first_name_en,
                        $citizen->father_name_en,
                        $citizen->middle_name_en,
                        $citizen->last_name_en,
                    ]))),
                    'first_name' => $citizen->first_name,
                    'father_name' => $citizen->father_name,
                    'middle_name' => $citizen->middle_name,
                    'last_name' => $citizen->last_name,
                    'first_name_en' => $citizen->first_name_en,
                    'father_name_en' => $citizen->father_name_en,
                    'middle_name_en' => $citizen->middle_name_en,
                    'last_name_en' => $citizen->last_name_en,
                    'phone' => $citizen->phone,
                    'birth_date' => $citizen->birth_date?->format('Y-m-d'),
                    'birth_place' => $citizen->birth_place,
                    'address' => $citizen->address,
                    'gender' => $citizen->gender,
                ],
            ],
        ]);
    }

}
