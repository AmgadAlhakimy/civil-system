<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Citizen;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ServiceRequestSeeder extends Seeder
{
    /** Number of test requests to create */
    private const COUNT = 60;

    public function run(): void
    {
        $citizens = Citizen::all();
        $users    = User::all();
        $branches = Branch::all();

        if ($citizens->isEmpty() || $users->isEmpty() || $branches->isEmpty()) {
            $this->command?->warn('Seed Citizens, Users and Branches first (empty tables found).');
            return;
        }

        $services = [
            ['key' => 'id_card_new', 'name' => 'إصدار بطاقة شخصية جديدة', 'category' => 'id_card', 'amount' => 3000],
            ['key' => 'id_card_renew', 'name' => 'تجديد بطاقة شخصية', 'category' => 'id_card', 'amount' => 2000],
            ['key' => 'id_card_lost', 'name' => 'بدل فاقد بطاقة شخصية', 'category' => 'id_card', 'amount' => 5000],
            ['key' => 'birth_certificate', 'name' => 'شهادة ميلاد', 'category' => 'certificate', 'amount' => 1000],
            ['key' => 'death_certificate', 'name' => 'شهادة وفاة', 'category' => 'certificate', 'amount' => 1000],
            ['key' => 'passport_new', 'name' => 'إصدار جواز سفر', 'category' => 'passport', 'amount' => 15000],
            ['key' => 'passport_renew', 'name' => 'تجديد جواز سفر', 'category' => 'passport', 'amount' => 12000],
            ['key' => 'family_card_new', 'name' => 'إصدار بطاقة عائلية', 'category' => 'family_card', 'amount' => 2500],
            ['key' => 'appointment', 'name' => 'حجز موعد', 'category' => 'appointment', 'amount' => 0],
        ];

        $rejectionReasons = [
            'الصورة الشخصية غير واضحة',
            'المستندات المرفقة غير مكتملة',
            'بيانات الطلب لا تطابق السجل المدني',
            'صورة الهوية منتهية الصلاحية',
            'إيصال الدفع غير صالح',
        ];

        $statusPool = array_merge(
            array_fill(0, 3, 'pending'),
            array_fill(0, 3, 'processing'),
            array_fill(0, 3, 'approved'),
            array_fill(0, 1, 'rejected'),
        );

        if (function_exists('activity')) {
            activity()->disableLogging();
        }

        $counters = [];

        for ($i = 0; $i < self::COUNT; $i++) {
            $service   = Arr::random($services);
            $citizen   = $citizens->random();
            $status    = Arr::random($statusPool);
            $createdAt = now()->subDays(rand(0, 45))->subMinutes(rand(0, 1440));

            $day = $createdAt->format('Ymd');
            $counters[$day] = ($counters[$day] ?? 0) + 1;
            $requestNumber = sprintf('REQ-%s-%04d', $day, $counters[$day]);

            $isFree = $service['amount'] === 0;
            $paymentMethod = $isFree ? null : Arr::random(['cash', 'card', 'transfer']);

            $paymentStatus = match (true) {
                $isFree => 'paid',
                in_array($status, ['approved'], true) => 'paid',
                $status === 'processing' => Arr::random(['paid', 'paid', 'pending']),
                $status === 'rejected' => Arr::random(['paid', 'failed']),
                default => Arr::random(['pending', 'failed']),
            };

            $paidAt = $paymentStatus === 'paid'
                ? (clone $createdAt)->addMinutes(rand(5, 120))
                : null;

            $paymentReference = $paymentStatus === 'paid'
                ? 'PAY-' . strtoupper(Str::random(12))
                : null;

            $reviewed = in_array($status, ['approved', 'rejected'], true);

            $reviewedAt = $reviewed
                ? (clone $createdAt)->addHours(rand(2, 72))
                : null;

            if ($reviewedAt && $reviewedAt->isFuture()) {
                $reviewedAt = now();
            }

            $approvedAt = $status === 'approved' ? $reviewedAt : null;

            $reviewNotes = $reviewed
                ? ($status === 'approved' ? 'تمت مراجعة الطلب والموافقة عليه.' : 'تمت مراجعة الطلب ورفضه.')
                : null;

            $resubmittable = $status === 'rejected' && (bool) rand(0, 1);
            $resubmissions = $status === 'rejected' ? rand(0, 2) : 0;

            $request = new ServiceRequest([
                'user_id' => $users->random()->id,
                'citizen_id' => $citizen->id,
                'branch_id' => $branches->random()->id,
                'reviewed_by' => $reviewed ? $users->random()->id : null,
                'request_number' => $requestNumber,
                'service_key' => $service['key'],
                'service_name' => $service['name'],
                'category' => $service['category'],
                'title' => $service['name'],
                'amount' => $service['amount'],
                'currency' => 'YER',
                'payment_method' => $paymentMethod,
                'payment_reference' => $paymentReference,
                'payment_status' => $paymentStatus,
                'paid_at' => $paidAt,
                'status' => $status,
                'rejection_reason' => $status === 'rejected' ? Arr::random($rejectionReasons) : null,
                'review_notes' => $reviewNotes,
                'submitted_at' => $createdAt,
                'reviewed_at' => $reviewedAt,
                'approved_at' => $approvedAt,
                'is_resubmittable' => $resubmittable,
                'resubmission_count' => $resubmissions,
                'last_resubmitted_at' => $resubmissions > 0
                    ? (clone $createdAt)->addDays(rand(1, 5))
                    : null,
                'data' => [
                    'notes' => 'طلب تجريبي',
                    'delivery_type' => Arr::random(['branch_pickup', 'delivery']),
                    'contact_phone' => '7' . rand(10000000, 99999999),
                ],
                'documents' => [
                    'photo' => 'requests/test/' . Str::uuid() . '.jpg',
                    'national_id' => 'requests/test/' . Str::uuid() . '.jpg',
                ],
            ]);

            $request->created_at = $createdAt;
            $request->updated_at = $reviewedAt ?? $createdAt;
            $request->save();
        }

        if (function_exists('activity')) {
            activity()->enableLogging();
        }

        $this->command?->info(self::COUNT . ' service requests seeded.');
    }
}
