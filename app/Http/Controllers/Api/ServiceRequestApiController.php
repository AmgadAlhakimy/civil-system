<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RequestStatusHistory;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ServiceRequestApiController extends Controller
{
    /**
     * جلب طلبات المستخدم
     */
    public function index(Request $request)
    {
        $query = ServiceRequest::with('citizen')
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $requests = $query->get()->map(
            fn ($req) => $this->formatRequest($req)
        );

        return response()->json([
            'status' => 'success',
            'data' => $requests,
        ]);
    }

    /**
     * إنشاء طلب جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_key' => 'required|string',
            'service_name' => 'required|string',
            'category' => 'required|string',
            'title' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'payment_method' => 'nullable|string',
            'payment_status' => 'nullable|string',
            'branch_id' => 'nullable|uuid|exists:branches,id',
            'data' => 'nullable|array',
            'documents' => 'nullable|array',
            'citizen_id' => 'nullable|uuid|exists:citizens,id',
        ], [
            'service_key.required' => 'نوع الخدمة مطلوب',
            'service_name.required' => 'اسم الخدمة مطلوب',
            'category.required' => 'الفئة مطلوبة',
            'title.required' => 'عنوان الطلب مطلوب',
            'amount.required' => 'المبلغ مطلوب',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // Birth certificate requests are linked to the newborn, not the applicant/father.
            if (in_array(strtolower(trim((string) $request->service_key)), ['birth_certificate', 'issue_birth_certificate'], true)) {
                $birthData = $request->input('data', []);
                $birthValidator = Validator::make($birthData, [
                    'newbornFirstName' => 'required|string|max:50',
                    'newbornFatherName' => 'required|string|max:50',
                    'newbornGrandfatherName' => 'required|string|max:50',
                    'newbornFamilyName' => 'required|string|max:50',
                    'birthDate' => 'required|date',
                    'gender' => 'required|string',
                    'fatherPhone' => 'required|string|max:20',
                ]);

                if ($birthValidator->fails()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'بيانات المولود غير مكتملة',
                        'errors' => $birthValidator->errors(),
                    ], 422);
                }
            }

            $serviceRequest = DB::transaction(function () use ($request) {
                // لا ننشئ سجلات مواطنين عند تقديم الطلب.
                // نحفظ بيانات المواطن داخل service_requests.data فقط،
                // ويُنشأ/يُربط المواطن لاحقاً أثناء اعتماد الطلب في Service Handler.
                // إذا أرسل التطبيق citizen_id لمواطن موجود مسبقاً، نحتفظ بالربط فقط.
                $data = $request->input('data', []);
                $documents = $request->input('documents', []);
                $citizenId = $request->citizen_id;

                $requestNumber = ServiceRequest::generateRequestNumber('REQ');

                return ServiceRequest::create([
                    'user_id' => $request->user()->id,
                    'citizen_id' => $citizenId,
                    'branch_id' => $request->branch_id,
                    'request_number' => $requestNumber,
                    'service_key' => $request->service_key,
                    'service_name' => $request->service_name,
                    'category' => $request->category,
                    'title' => $request->title,
                    'amount' => $request->amount,
                    'currency' => $request->currency ?? 'YER',
                    'payment_method' => $request->payment_method,
                    'payment_status' => $request->payment_status ?? 'pending',
                    'status' => 'pending',
                    'data' => $data,
                    'documents' => $documents,
                ]);
            });

            return response()->json([
                'status' => 'success',
                'message' => 'تم إنشاء الطلب بنجاح',
                'data' => $this->formatRequest(
                    $serviceRequest->load('citizen')
                ),
            ], 201);

        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'تعذر إنشاء الطلب: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * جلب طلب واحد
     */
    public function show(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::with('citizen')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$serviceRequest) {
            return response()->json([
                'status' => 'error',
                'message' => 'الطلب غير موجود',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $this->formatRequest($serviceRequest),
        ]);
    }

    /**
     * تاريخ حالات الطلب (Timeline)
     */
    public function history(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::with('citizen')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$serviceRequest) {
            return response()->json([
                'status' => 'error',
                'message' => 'الطلب غير موجود',
            ], 404);
        }

        $history = RequestStatusHistory::where('service_request_id', $id)
            ->with('changedBy')
            ->orderBy('created_at')
            ->get()
            ->map(fn ($h) => [
                'from_status' => $h->from_status,
                'from_label' => $h->from_status
                    ? $this->statusLabel($h->from_status)
                    : null,
                'to_status' => $h->to_status,
                'to_label' => $this->statusLabel($h->to_status),
                'notes' => $h->notes,
                'changed_by' => $h->changedBy?->full_name
                    ?? $h->changedBy?->name,
                'created_at' => $h->created_at?->toIso8601String(),
            ]);

        return response()->json([
            'status' => 'success',
            'data' => [
                'request' => $this->formatRequest($serviceRequest),
                'timeline' => $history,
            ],
        ]);
    }

    /**
     * إعادة إرسال طلب مرفوض بعد التعديل
     */
    public function resubmit(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$serviceRequest) {
            return response()->json([
                'status' => 'error',
                'message' => 'الطلب غير موجود',
            ], 404);
        }

        if ($serviceRequest->status !== 'rejected') {
            return response()->json([
                'status' => 'error',
                'message' => 'لا يمكن تعديل طلب غير مرفوض',
            ], 400);
        }

        if (!$serviceRequest->is_resubmittable) {
            return response()->json([
                'status' => 'error',
                'message' => 'هذا الرفض نهائي ولا يمكن التعديل عليه',
            ], 400);
        }

        if ($serviceRequest->resubmission_count >= 3) {
            return response()->json([
                'status' => 'error',
                'message' => 'تجاوزت الحد الأقصى لإعادة الإرسال (3 مرات)',
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'data' => 'nullable|array',
            'documents' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        RequestStatusHistory::create([
            'service_request_id' => $serviceRequest->id,
            'from_status' => 'rejected',
            'to_status' => 'pending',
            'notes' => 'أُعيد الإرسال بعد تعديل البيانات/الوثائق',
            'changed_by' => $request->user()->id,
        ]);

        // احتفظ بكل المستندات السابقة، واستبدل فقط المفاتيح التي وصلت بمستندات جديدة.
        // إعادة إرسال مستند واحد لا ينبغي أن تحذف بقية مستندات الطلب.
        $existingDocuments = $serviceRequest->documents;
        if (is_string($existingDocuments)) {
            $existingDocuments = json_decode($existingDocuments, true) ?: [];
        }
        if (!is_array($existingDocuments)) {
            $existingDocuments = [];
        }

        $incomingDocuments = $request->input('documents');
        if (is_string($incomingDocuments)) {
            $incomingDocuments = json_decode($incomingDocuments, true) ?: [];
        }
        if (!is_array($incomingDocuments)) {
            $incomingDocuments = [];
        }

        // دمج على مستوى أسماء المستندات؛ الجديد يستبدل القديم لنفس المفتاح فقط.
        $mergedDocuments = array_replace($existingDocuments, $incomingDocuments);

        $serviceRequest->update([
            'status' => 'pending',
            'rejection_reason' => null,
            'is_resubmittable' => false,
            'data' => $request->input('data') ?? $serviceRequest->data,
            'documents' => $mergedDocuments,
            'resubmission_count' => $serviceRequest->resubmission_count + 1,
            'last_resubmitted_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم إعادة إرسال الطلب — سيراجعه الموظف قريباً',
            'data' => $this->formatRequest(
                $serviceRequest->fresh()->load('citizen')
            ),
        ]);
    }

    /**
     * رفض الطلب (من قبل الموظف — API)
     */
    public function rejectByEmployee(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
            'is_resubmittable' => 'required|boolean',
        ]);

        $serviceRequest = ServiceRequest::findOrFail($id);
        $oldStatus = $serviceRequest->status;

        RequestStatusHistory::create([
            'service_request_id' => $serviceRequest->id,
            'from_status' => $oldStatus,
            'to_status' => 'rejected',
            'notes' => $request->rejection_reason,
            'changed_by' => $request->user()->id,
        ]);

        $serviceRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'is_resubmittable' => true,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم رفض الطلب',
            'data' => $this->formatRequest(
                $serviceRequest->fresh()->load('citizen')
            ),
        ]);
    }

    /**
     * إلغاء طلب (من قبل المستخدم)
     */
    public function cancel(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$serviceRequest) {
            return response()->json([
                'status' => 'error',
                'message' => 'الطلب غير موجود',
            ], 404);
        }

        if (!in_array($serviceRequest->status, ['pending', 'processing'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'لا يمكن إلغاء الطلب في حالته الحالية',
            ], 400);
        }

        $serviceRequest->update([
            'status' => 'rejected',
            'rejection_reason' => 'أُلغي من قبل المستخدم',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم إلغاء الطلب',
            'data' => $this->formatRequest(
                $serviceRequest->fresh()->load('citizen')
            ),
        ]);
    }

    /**
     * تنسيق الطلب للإرجاع
     */
    private function formatRequest(ServiceRequest $req): array
    {
        $citizen = $req->citizen;

        // بيانات الطلب محفوظة كمصفوفة بفضل casts في ServiceRequest model.
        $data = is_array($req->data) ? $req->data : [];

        // الاسم ورقم البطاقة قد يكونان داخل data حتى عندما لا يكون citizen_id مرتبطاً.
        $fullName = $data['fullName']
            ?? $data['full_name']
            ?? $data['fullNameAr']
            ?? $data['name']
            ?? null;

        $cardNumber = $data['cardNumber']
            ?? $data['card_number']
            ?? $data['currentIdCardNumber']
            ?? $data['idCardNumber']
            ?? $data['identityCardNumber']
            ?? null;

        // استخدام بيانات المواطن المرتبط كخيار احتياطي فقط.
        if (!$fullName && $citizen) {
            $fullName = trim(implode(' ', array_filter([
                $citizen->first_name,
                $citizen->father_name,
                $citizen->middle_name,
                $citizen->last_name,
            ], fn ($part) => filled($part))));
        }

        if ($fullName) {
            $data['fullName'] = $fullName;
        }

        if ($cardNumber) {
            $data['cardNumber'] = $cardNumber;
        }

        $citizenData = null;

        if ($citizen) {
            $nameParts = [
                $citizen->first_name,
                $citizen->father_name,
                $citizen->middle_name,
                $citizen->last_name,
            ];

            $citizenData = [
                'id' => $citizen->id,
                'full_name' => trim(implode(' ', array_filter(
                    $nameParts,
                    fn ($part) => filled($part)
                ))),
                'first_name' => $citizen->first_name,
                'father_name' => $citizen->father_name,
                'middle_name' => $citizen->middle_name,
                'last_name' => $citizen->last_name,
                'mother_name' => $citizen->mother_name,
                'first_name_en' => $citizen->first_name_en,
                'father_name_en' => $citizen->father_name_en,
                'middle_name_en' => $citizen->middle_name_en,
                'last_name_en' => $citizen->last_name_en,
                'birth_date' => $citizen->birth_date?->format('Y-m-d'),
                'birth_place' => $citizen->birth_place,
                'birth_place_en' => $citizen->birth_place_en,
                'gender' => $citizen->gender,
                'blood_type' => $citizen->blood_type,
                'occupation' => $citizen->occupation,
                'occupation_en' => $citizen->occupation_en,
                'address' => $citizen->address,
                'phone' => $citizen->phone,
                'email' => $citizen->email,
                'photo' => $citizen->photo,
                'is_active' => (bool) $citizen->is_active,
                'verification_status' => $citizen->verification_status,
                'verified_at' => $citizen->verified_at?->toIso8601String(),
            ];
        }

        return [
            'id' => $req->id,
            'user_id' => $req->user_id,
            'citizen_id' => $req->citizen_id,

            'request_number' => $req->request_number,
            'service_key' => $req->service_key,
            'service_name' => $req->service_name,
            'category' => $req->category,
            'category_label' => $req->category_label,
            'title' => $req->title,

            // حقول مستقلة لتسهيل عرضها في Flutter وأي واجهة أخرى.
            'full_name' => $fullName,
            'card_number' => $cardNumber,

            'amount' => (float) $req->amount,
            'currency' => $req->currency,
            'formatted_amount' => $req->formatted_amount,

            'payment_method' => $req->payment_method,
            'payment_status' => $req->payment_status,
            'payment_status_label' => $req->payment_status_label,

            'status' => $req->status,
            'status_label' => $req->status_label,
            'rejection_reason' => $req->rejection_reason,

            'is_resubmittable' => (bool) $req->is_resubmittable,
            'resubmission_count' => (int) $req->resubmission_count,
            'last_resubmitted_at' => $req->last_resubmitted_at?->toIso8601String(),

            'can_resubmit' => $req->status === 'rejected'
                && $req->is_resubmittable
                && $req->resubmission_count < 3,

            'branch_id' => $req->branch_id,
            'branch_name' => $req->branch?->name,

            'citizen' => $citizenData,
            'data' => $data,
            'documents' => $req->documents,

            'reviewed_at' => $req->reviewed_at?->toIso8601String(),
            'created_at' => $req->created_at?->toIso8601String(),
            'updated_at' => $req->updated_at?->toIso8601String(),
        ];
    }

    /**
     * التسمية العربية للحالة
     */
    private function statusLabel(?string $status): string
    {
        return match ($status) {
            'pending' => 'قيد الانتظار',
            'processing' => 'قيد المعالجة',
            'approved' => 'موافق عليه',
            'rejected' => 'مرفوض',
            'completed' => 'مكتمل',
            'cancelled' => 'ملغي',
            'on_hold' => 'معلّق',
            'under_review' => 'قيد المراجعة',
            default => $status ?? 'غير محدد',
        };
    }

    /**
     * جلب طلبات حسب الفئة
     */
    public function byCategory(Request $request, string $category)
    {
        $allowed = [
            'id_card',
            'certificate',
            'passport',
            'family_card',
            'appointment',
        ];

        if (!in_array($category, $allowed)) {
            return response()->json([
                'message' => 'فئة غير معروفة',
            ], 404);
        }

        $requests = ServiceRequest::with('citizen')
            ->where('user_id', $request->user()->id)
            ->where('category', $category)
            ->latest()
            ->get()
            ->map(fn ($req) => $this->formatRequest($req));

        return response()->json([
            'status' => 'success',
            'data' => $requests,
        ]);
    }
}
