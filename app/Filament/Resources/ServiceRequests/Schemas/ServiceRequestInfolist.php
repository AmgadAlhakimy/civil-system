<?php

namespace App\Filament\Resources\ServiceRequests\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use App\Models\DocumentVerification;
use Illuminate\Support\Facades\Storage;

class ServiceRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ═══════════════════════════════════════════════
                // معلومات الطلب
                // ═══════════════════════════════════════════════
                Section::make('معلومات الطلب')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('request_number')
                                ->label('رقم الطلب')
                                ->badge()
                                ->color('primary')
                                ->copyable()
                                ->fontFamily('mono'),

                            TextEntry::make('service_name')
                                ->label('الخدمة')
                                ->weight('bold'),

                            TextEntry::make('category_label')
                                ->label('الفئة')
                                ->badge()
                                ->color('info'),

                            TextEntry::make('title')
                                ->label('العنوان')
                                ->columnSpanFull(),

                            TextEntry::make('formatted_amount')
                                ->label('المبلغ')
                                ->weight('bold')
                                ->color('success')
                                ->icon('heroicon-o-banknotes'),

                            TextEntry::make('payment_status_label')
                                ->label('حالة الدفع')
                                ->badge(),

                            TextEntry::make('status_label')
                                ->label('حالة الطلب')
                                ->badge(),

                            TextEntry::make('branch.name')
                                ->label('الفرع')
                                ->placeholder('غير محدد'),

                            TextEntry::make('user.name')
                                ->label('صاحب الطلب')
                                ->icon('heroicon-o-user'),
                        ]),
                    ])->columnSpanFull(),

                // ═══════════════════════════════════════════════
                // ✅ البيانات المُدخلة — بدون UUIDs
                // ═══════════════════════════════════════════════
                Section::make('البيانات المُدخلة')
                    ->icon('heroicon-o-document-text')
                    ->collapsible()
                    ->schema([
                        TextEntry::make('data_display')
                            ->label('')
                            ->state(fn ($record) => self::formatDataAsHtml($record->data))
                            ->html()
                            ->columnSpanFull()
                            ->extraAttributes(['dir' => 'rtl', 'style' => 'text-align:right;']),
                    ])->columnSpanFull(),

                // ═══════════════════════════════════════════════
                // ✅ المستندات — عرض الصور عبر Markdown
                // ═══════════════════════════════════════════════
                Section::make('المستندات المرفوعة')
                    ->icon('heroicon-o-folder-open')
                    ->collapsible()
                    ->schema([
                        TextEntry::make('documents_html')
                            ->label('')
                            ->state(fn ($record) => self::formatDocumentsAsHtml(self::mergeDocumentData($record->documents, $record->data)))
                            ->html()
                            ->columnSpanFull(),
                    ])->columnSpanFull(),

                // ═══════════════════════════════════════════════
                // نتائج الفحص الآلي للمستندات
                Section::make('نتائج الفحص الآلي للمستندات')
                    ->icon('heroicon-o-shield-check')
                    ->description('نتائج مساعدة للمراجع، ولا تُعد قرار قبول أو رفض تلقائياً.')
                    ->collapsible()
                    ->schema([
                        TextEntry::make('document_verifications_html')
                            ->label('')
                            ->state(fn ($record) => self::formatDocumentVerifications($record))
                            ->html()
                            ->columnSpanFull(),
                    ])->columnSpanFull(),

                // المراجعة
                // ═══════════════════════════════════════════════
                Section::make('المراجعة')
                    ->icon('heroicon-o-check-badge')
                    ->collapsible()
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('reviewedBy.name')
                                ->label('المراجع')
                                ->placeholder('لم تتم المراجعة'),

                            TextEntry::make('reviewed_at')
                                ->label('تاريخ المراجعة')
                                ->dateTime('Y/m/d H:i')
                                ->placeholder('لم تتم المراجعة'),

                            TextEntry::make('rejection_reason')
                                ->label('سبب الرفض')
                                ->placeholder('لا يوجد')
                                ->color('danger')
                                ->columnSpanFull(),

                            TextEntry::make('created_at')
                                ->label('تاريخ الإنشاء')
                                ->dateTime('Y/m/d H:i'),

                            TextEntry::make('updated_at')
                                ->label('آخر تحديث')
                                ->dateTime('Y/m/d H:i'),
                        ]),
                    ])->columnSpanFull(),
            ]);
    }

    // ═══════════════════════════════════════════════════════════
    // Helpers
    // ═══════════════════════════════════════════════════════════

    /**
     * عرض بيانات الطلب كبطاقات عربية مرتبة، مع فصل بيانات الأب والأم.
     */
    protected static function formatDataAsHtml($data): string
    {
        $items = self::formatData($data);

        if (isset($items['—'])) {
            return '<div dir="rtl" style="text-align:right;color:#6b7280;padding:12px;">لا توجد بيانات</div>';
        }

        // توزيع الحقول حسب معناها، وليس بمجرد وجود كلمة "الأب" أو "الأم".
        // هذا يمنع وضع اسم والد المتوفى ضمن بيانات الأب الخاصة بمقدم الطلب.
        $sections = [
            'بيانات المتوفى' => [],
            'بيانات الوفاة ومكانها' => [],
            'بيانات الميلاد' => [],
            'بيانات مقدم الطلب' => [],
            'بيانات الإقامة' => [],
            'بيانات الأب' => [],
            'بيانات الأم' => [],
            'بيانات أخرى' => [],
        ];

        foreach ($items as $label => $value) {
            $labelText = trim((string) $label);

            if (
                str_contains($labelText, 'المتوفى')
                && !str_contains($labelText, 'تاريخ الوفاة')
            ) {
                $sections['بيانات المتوفى'][$labelText] = $value;
            } elseif (
                str_contains($labelText, 'الوفاة')
                || str_contains($labelText, 'مكان الوفاة')
            ) {
                $sections['بيانات الوفاة ومكانها'][$labelText] = $value;
            } elseif (str_contains($labelText, 'الميلاد')) {
                $sections['بيانات الميلاد'][$labelText] = $value;
            } elseif (
                str_contains($labelText, 'مقدم الطلب')
                || str_contains($labelText, 'صلة القرابة')
                || str_contains($labelText, 'هاتف مقدم الطلب')
            ) {
                $sections['بيانات مقدم الطلب'][$labelText] = $value;
            } elseif (str_contains($labelText, 'الإقامة')) {
                $sections['بيانات الإقامة'][$labelText] = $value;
            } elseif (
                str_contains($labelText, 'للأب')
                || in_array($labelText, ['هاتف الأب', 'رقم هوية الأب', 'الرقم الوطني للأب'], true)
            ) {
                $sections['بيانات الأب'][$labelText] = $value;
            } elseif (
                str_contains($labelText, 'للأم')
                || in_array($labelText, ['هاتف الأم', 'رقم هوية الأم', 'الرقم الوطني للأم'], true)
            ) {
                $sections['بيانات الأم'][$labelText] = $value;
            } else {
                $sections['بيانات أخرى'][$labelText] = $value;
            }
        }

        $html = '<div dir="rtl" style="display:grid;gap:16px;text-align:right;">';

        foreach ($sections as $heading => $fields) {
            if ($fields === []) {
                continue;
            }

            $html .= '<section style="border:1px solid #e5e7eb;border-radius:12px;padding:14px;background:#fff;">';
            $html .= '<h3 style="font-size:15px;font-weight:800;color:#111827;margin:0 0 12px;text-align:right;">' . e($heading) . '</h3>';
            $html .= '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:10px;">';

            foreach ($fields as $label => $value) {
                $displayValue = is_scalar($value) ? (string) $value : '';
                $html .= '<div style="padding:10px 12px;border:1px solid #f1f5f9;border-radius:9px;background:#f8fafc;min-width:0;">';
                $html .= '<div style="font-size:12px;color:#64748b;margin-bottom:5px;">' . e($label) . '</div>';
                $html .= '<div style="font-size:14px;font-weight:700;color:#1f2937;white-space:pre-line;overflow-wrap:anywhere;">' . e($displayValue) . '</div>';
                $html .= '</div>';
            }

            $html .= '</div></section>';
        }

        return $html . '</div>';
    }

    /**
     * تحويل data إلى array جاهز للعرض
     */
    protected static function formatData($data): array
    {
        if (!is_array($data)) {
            if (is_string($data) && !empty($data)) {
                $decoded = json_decode($data, true);
                $data = is_array($decoded) ? $decoded : [];
            } else {
                $data = [];
            }
        }

        $labels = [
            // بيانات الأب والأم في طلبات البطاقة العائلية
            'fatherFullName' => 'الاسم الكامل للأب',
            'father_full_name' => 'الاسم الكامل للأب',
            'fatherNationalId' => 'الرقم الوطني للأب',
            'father_national_id' => 'الرقم الوطني للأب',
            'fatherIdNumber' => 'رقم هوية الأب',
            'father_id_number' => 'رقم هوية الأب',
            'fatherPhone' => 'هاتف الأب',
            'father_phone' => 'هاتف الأب',
            'motherFullName' => 'الاسم الكامل للأم',
            'mother_full_name' => 'الاسم الكامل للأم',
            'motherNationalId' => 'الرقم الوطني للأم',
            'mother_national_id' => 'الرقم الوطني للأم',
            'motherIdNumber' => 'رقم هوية الأم',
            'mother_id_number' => 'رقم هوية الأم',
            'motherPhone' => 'هاتف الأم',
            'mother_phone' => 'هاتف الأم',
            'fullName' => 'الاسم الكامل',
            'full_name' => 'الاسم الكامل',
            'fullNameAr' => 'الاسم الكامل',
            'name' => 'الاسم الكامل',
            'card_number' => 'رقم البطاقة الشخصية',
            'idCardNumber' => 'رقم البطاقة الشخصية',
            'currentIdCardNumber' => 'رقم البطاقة الشخصية الحالية',
            'identityCardNumber' => 'رقم البطاقة الشخصية',
            'currentCardNumber' => 'رقم البطاقة الشخصية الحالية',
            'idNumber' => 'رقم الهوية',
            'identityNumber' => 'رقم الهوية',
            'firstName' => 'الاسم الأول',
            'fatherName' => 'اسم الأب',
            'grandfatherName' => 'اسم الجد',
            'familyName' => 'اللقب',
            // بيانات جواز السفر باللغتين كما أدخلها مقدم الطلب
            'firstNameAr' => 'الاسم الأول (عربي)',
            'firstNameEn' => 'الاسم الأول (إنجليزي)',
            'fatherNameAr' => 'اسم الأب (عربي)',
            'fatherNameEn' => 'اسم الأب (إنجليزي)',
            'grandfatherNameAr' => 'اسم الجد (عربي)',
            'grandfatherNameEn' => 'اسم الجد (إنجليزي)',
            'familyNameAr' => 'اللقب (عربي)',
            'familyNameEn' => 'اللقب (إنجليزي)',
            'birthPlaceAr' => 'مكان الميلاد (عربي)',
            'birthPlaceEn' => 'مكان الميلاد (إنجليزي)',
            'areaAr' => 'المنطقة أو العزلة (عربي)',
            'areaEn' => 'المنطقة أو العزلة (إنجليزي)',
            'villageAr' => 'القرية أو الحارة (عربي)',
            'villageEn' => 'القرية أو الحارة (إنجليزي)',
            'cardNumber' => 'رقم البطاقة',
            'nationalId' => 'الرقم الوطني',
            'phone' => 'رقم الهاتف',
            'email' => 'البريد الإلكتروني',
            'gender' => 'الجنس',
            'birthDate' => 'تاريخ الميلاد',
            'birth_date' => 'تاريخ الميلاد',
            'maritalStatus' => 'الحالة الاجتماعية',
            'area' => 'المنطقة/العزلة',
            'village' => 'القرية/الحارة',
            'addressDetails' => 'تفاصيل العنوان',
            'residenceGovernorateName' => 'محافظة الإقامة',
            'residenceDistrictName' => 'مديرية الإقامة',
            'residenceArea' => 'عزلة الإقامة',
            'residenceVillage' => 'قرية الإقامة',
            'birthGovernorateName' => 'محافظة الميلاد',
            'birthDistrictName' => 'مديرية الميلاد',
            'birthArea' => 'عزلة الميلاد',
            'birthVillage' => 'قرية الميلاد',
            'birth_governorate_name' => 'محافظة الميلاد',
            'birth_district_name' => 'مديرية الميلاد',
            'birth_area' => 'عزلة الميلاد',
            'birth_village' => 'قرية الميلاد',
            'residence_governorate_name' => 'محافظة الإقامة',
            'residence_district_name' => 'مديرية الإقامة',
            'residence_area' => 'عزلة الإقامة',
            'residence_village' => 'قرية الإقامة',
            'branchName' => 'الفرع',
            'reason' => 'سبب التجديد',
            'job' => 'المهنة',
            'notes' => 'ملاحظات',
            // بيانات المتوفى (تطبيق Flutter)
            'deceasedFirstName' => 'الاسم الأول للمتوفى',
            'deceased_first_name' => 'الاسم الأول للمتوفى',
            'deceasedFatherName' => 'اسم الأب للمتوفى',
            'deceased_father_name' => 'اسم الأب للمتوفى',
            'deceasedGrandfatherName' => 'اسم الجد للمتوفى',
            'deceased_grandfather_name' => 'اسم الجد للمتوفى',
            'deceasedFamilyName' => 'اسم العائلة للمتوفى',
            'deceased_family_name' => 'اسم العائلة للمتوفى',
            'deceasedFullName' => 'الاسم الكامل للمتوفى',
            'deceased_full_name' => 'الاسم الكامل للمتوفى',
            'deceasedName' => 'اسم المتوفى الكامل',
            'deceased_name' => 'اسم المتوفى الكامل',
            'deathDate' => 'تاريخ الوفاة',
            'death_date' => 'تاريخ الوفاة',
            'deathPlace' => 'مكان الوفاة',
            'death_place' => 'مكان الوفاة',
            'deathCase' => 'حالة الوفاة',
            'death_case' => 'حالة الوفاة',
            'deathGovernorateName' => 'محافظة الوفاة',
            'death_governorate_name' => 'محافظة الوفاة',
            'deathDistrictName' => 'مديرية الوفاة',
            'death_district_name' => 'مديرية الوفاة',
            'deathArea' => 'عزلة الوفاة',
            'death_area' => 'عزلة الوفاة',
            'deathVillage' => 'قرية الوفاة',
            'death_village' => 'قرية الوفاة',
            'applicantName' => 'اسم مقدم الطلب',
            'applicant_name' => 'اسم مقدم الطلب',
            'applicantPhone' => 'رقم هاتف مقدم الطلب',
            'applicant_phone' => 'رقم هاتف مقدم الطلب',
            'phone' => 'رقم هاتف مقدم الطلب',
            'relationship' => 'صلة القرابة',
            'branchName' => 'الفرع',
            'newbornFirstName' => 'اسم المولود الأول',
            'newbornFatherName' => 'اسم الأب',
            'newbornGrandfatherName' => 'اسم الجد',
            'newbornFamilyName' => 'اللقب',
            'familyMembers' => 'أفراد الأسرة',
            'isRenewal' => 'تجديد',
        ];

        $exclude = [
            'documents',
            'transactionId',
            'paymentPhone',
            'birthGovernorateId',
            'birthDistrictId',
            'residenceGovernorateId',
            'residenceDistrictId',
            'deathGovernorateId',
            'deathDistrictId',
            'deathGovernorate_id',
            'deathDistrict_id',
            'death_governorate_id',
            'death_district_id',
            'deathGovernorateUuid',
            'deathDistrictUuid',
            'branchId',
        ];

        $result = [];

        foreach ($data as $key => $value) {
            if (
                in_array($key, $exclude, true)
                || self::isTechnicalDataKey((string) $key)
                || self::isUploadedDocumentField((string) $key, $value)
            ) {
                continue;
            }

            $label = $labels[$key] ?? self::arabicDataLabel((string) $key);

            // ✅ معالجة التواريخ
            if (str_contains(strtolower($key), 'date') && is_string($value) && !empty($value)) {
                try {
                    $date = \Carbon\Carbon::parse($value);
                    $value = $date->format('Y/m/d');
                } catch (\Exception $e) {
                    // اترك القيمة كما هي
                }
            }

            if (is_array($value)) {
                // نتائج الفحص الآلي قد تُحفظ داخل data أيضاً؛ لا نعرضها هنا
                // حتى لا تظهر حقول مثل status وconfidence وبيانات إضافية للمواطن.
                if (self::isVerificationMetadataArray($value) || self::isVerificationDataKey((string) $key)) {
                    continue;
                }
                if ($key === 'familyMembers') {
                    $members = [];
                    foreach ($value as $i => $member) {
                        if (is_array($member)) {
                            $name = $member['fullName'] ?? 'فرد';
                            $relation = $member['relation'] ?? '';
                            $members[] = "فرد " . ($i + 1) . ": {$name} ({$relation})";
                        } else {
                            $members[] = "فرد " . ($i + 1) . ": " . (string) $member;
                        }
                    }
                    $result[$label] = implode("\n", $members);
                } else {
                    $nestedValue = self::formatNestedDataValue($value);
                    if ($nestedValue !== '') {
                        $result[$label] = $nestedValue;
                    }
                }
            } elseif (is_bool($value)) {
                $result[$label] = $value ? 'نعم' : 'لا';
            } else {
                $val = self::translateDisplayValue((string) ($value ?? '—'));
                $result[$label] = $val === '' ? '—' : $val;
            }
        }

        return empty($result) ? ['—' => 'لا توجد بيانات'] : $result;
    }

    /** عرض البيانات المتداخلة بشكل مقروء ومترجم بدلاً من JSON الخام. */
    protected static function formatNestedDataValue(array $value, string $prefix = ''): string
    {
        // إذا كانت المصفوفة نفسها نتيجة فحص آلي، فلا نعرضها ضمن بيانات المواطن.
        if (self::isVerificationMetadataArray($value)) {
            return '';
        }

        $lines = [];
        foreach ($value as $key => $item) {
            if ($item === null || $item === '') continue;
            if (!is_int($key) && (self::isTechnicalDataKey((string) $key) || self::isVerificationDataKey((string) $key))) {
                continue;
            }
            if (is_array($item) && self::isVerificationMetadataArray($item)) {
                continue;
            }
            $label = is_int($key) ? 'عنصر ' . ($key + 1) : self::arabicDataLabel((string) $key);
            $fullLabel = $prefix !== '' ? $prefix . ' - ' . $label : $label;
            if (is_array($item)) {
                $nested = self::formatNestedDataValue($item, $fullLabel);
                if ($nested !== '') $lines[] = $nested;
            } elseif (is_bool($item)) {
                $lines[] = $fullLabel . ': ' . ($item ? 'نعم' : 'لا');
            } elseif (is_scalar($item)) {
                $lines[] = $fullLabel . ': ' . self::translateDisplayValue((string) $item);
            }
        }
        return implode("\n", $lines);
    }

    /** يحدد مفاتيح نتائج الفحص الآلي التي لا تخص البيانات التي أدخلها المواطن. */
    protected static function isVerificationDataKey(string $key): bool
    {
        $normalized = strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $key) ?? $key);
        return str_contains($normalized, 'verification')
            || str_contains($normalized, 'document_check')
            || str_contains($normalized, 'document_scan')
            || str_contains($normalized, 'scan_result')
            || str_contains($normalized, 'check_result');
    }

    /** يتعرف على كائن نتيجة الفحص حتى لو كان محفوظاً داخل data تحت اسم مستند. */
    protected static function isVerificationMetadataArray(array $value): bool
    {
        $keys = array_map(static fn ($key) => strtolower((string) $key), array_keys($value));
        $hasStatus = in_array('status', $keys, true);
        $hasLabel = in_array('label', $keys, true);
        $hasVerificationMetadata = count(array_intersect($keys, [
            'confidence', 'verification_id', 'server_status', 'risk_assessment',
            'official_verification', 'risk_score', 'raw_response', 'document_reference',
        ])) > 0;

        return $hasStatus && ($hasLabel || $hasVerificationMetadata) && $hasVerificationMetadata;
    }

    /** استبعاد بيانات النظام الداخلية فقط، مع الإبقاء على حقول المواطن. */
    protected static function isTechnicalDataKey(string $key): bool
    {
        $normalized = strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $key) ?? $key);
        return in_array($normalized, [
            'verification_id', 'service_request_id', 'user_id', 'transaction_id',
            'payment_transaction_id', 'payment_txn_id', 'txn_id', 'server_status',
            'risk_assessment', 'risk_score', 'risk_level', 'confidence',
            'official_verification', 'verification_results', 'document_verifications',
            'raw_response', 'sha256', 'payment_reference',
        ], true)
            || str_contains($normalized, 'verification_id')
            || str_contains($normalized, 'transaction')
            || str_contains($normalized, 'raw_response');
    }

    /** ترجمة أسماء الحقول غير المدرجة صراحةً حتى لا يظهر اسم برمجي بالإنجليزية. */
    protected static function arabicDataLabel(string $key): string
    {
        $key = strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $key) ?? $key);
        $words = [
            'first' => 'الأول', 'name' => 'الاسم', 'father' => 'الأب', 'mother' => 'الأم',
            'grandfather' => 'الجد', 'family' => 'العائلة', 'last' => 'الأخير', 'full' => 'الكامل',
            'national' => 'الوطني', 'id' => 'الهوية', 'phone' => 'الهاتف', 'number' => 'الرقم',
            'birth' => 'الميلاد', 'death' => 'الوفاة', 'date' => 'التاريخ', 'gender' => 'الجنس',
            'marital' => 'الاجتماعية', 'status' => 'الحالة', 'address' => 'العنوان',
            'details' => 'التفاصيل', 'reason' => 'السبب', 'notes' => 'ملاحظات', 'job' => 'العمل',
            'occupation' => 'المهنة', 'governorate' => 'المحافظة', 'district' => 'المديرية',
            'area' => 'العزلة', 'village' => 'القرية', 'relationship' => 'صلة القرابة',
            'applicant' => 'مقدم الطلب', 'deceased' => 'المتوفى', 'newborn' => 'المولود',
            'branch' => 'الفرع', 'email' => 'البريد الإلكتروني', 'card' => 'البطاقة',
            'current' => 'الحالية', 'renewal' => 'التجديد', 'member' => 'الفرد',
            'members' => 'الأفراد', 'relation' => 'القرابة', 'place' => 'المكان',
            'case' => 'الحالة', 'seat' => 'الجلوس', 'certificate' => 'الشهادة',
            'type' => 'النوع', 'is' => '', 'has' => '', 'selected' => 'المحدد',
        ];
        $parts = preg_split('/[_\s]+/', trim($key)) ?: [];
        $translated = array_values(array_filter(array_map(fn ($part) => $words[$part] ?? null, $parts)));
        return $translated !== [] ? implode(' ', $translated) : 'بيانات إضافية';
    }

    /** تحويل القيم الشائعة إلى العربية دون تغيير القيمة المخزنة. */
    protected static function translateDisplayValue(string $value): string
    {
        $map = [
            'male' => 'ذكر', 'female' => 'أنثى',
            'single' => 'أعزب', 'married' => 'متزوج', 'divorced' => 'مطلق', 'widowed' => 'أرمل',
            'yes' => 'نعم', 'no' => 'لا', 'true' => 'نعم', 'false' => 'لا',
            'pending' => 'قيد الانتظار', 'approved' => 'مقبول', 'rejected' => 'مرفوض',
            'active' => 'نشط', 'inactive' => 'غير نشط',
            'paid' => 'مدفوع', 'unpaid' => 'غير مدفوع', 'failed' => 'فشل',
            'renewal' => 'تجديد', 'replacement' => 'بدل فاقد أو تالف',
            'new' => 'جديد', 'old' => 'قديم',
        ];
        $normalized = strtolower(trim($value));
        return $map[$normalized] ?? $value;
    }

    /**
     * ✅ تحويل documents إلى HTML يعرض الصور مباشرة
     */
    /**
     * بعض إصدارات التطبيق تحفظ مرفقات التجديد داخل data بدلاً من documents.
     * نجمعها هنا لعرضها كمرفقات مسماة، ولا نعرض مساراتها ضمن بيانات المواطن.
     */
    protected static function mergeDocumentData($documents, $data): array
    {
        if (is_string($documents)) {
            $decoded = json_decode($documents, true);
            $documents = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($documents)) {
            $documents = [];
        }

        if (is_string($data)) {
            $decoded = json_decode($data, true);
            $data = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($data)) {
            return $documents;
        }

        // بعض نسخ التطبيق تضع المرفقات داخل data.documents.
        if (isset($data['documents'])) {
            $nestedDocuments = $data['documents'];
            if (is_string($nestedDocuments)) {
                $nestedDocuments = json_decode($nestedDocuments, true) ?: [];
            }
            if (is_array($nestedDocuments)) {
                $documents = array_replace($documents, $nestedDocuments);
            }
        }

        foreach ($data as $key => $value) {
            if ($key === 'documents') {
                continue;
            }

            if (self::isUploadedDocumentField((string) $key, $value)) {
                // لا تستبدل قيمة صالحة محفوظة في documents بقيمة null أو فارغة في data.
                if (is_array($value)) {
                    $hasPath = collect(['url', 'path', 'file_path', 'filePath', 'file', 'download_url'])
                        ->contains(fn ($pathKey) => isset($value[$pathKey]) && is_string($value[$pathKey]) && trim($value[$pathKey]) !== '');
                } else {
                    $hasPath = is_string($value) && trim($value) !== '';
                }

                if ($hasPath && (!isset($documents[$key]) || $documents[$key] === '' || $documents[$key] === null)) {
                    $documents[$key] = $value;
                }
            }
        }

        return $documents;
    }

    /**
     * يتعرف على قيمة مرفق محفوظة كرابط أو مسار أو كائن يحوي path/url.
     */
    protected static function isUploadedDocumentField(string $key, $value): bool
    {
        $normalized = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $key) ?? $key);

        $knownDocumentKeys = [
            'currentidcardfront', 'currentidcardback',
            'personalphoto', 'personalphotoone', 'personalphototwo',
            'identitydocument', 'supportingdocument',
            'fathercardfront', 'fathercardback',
            'fatherfront', 'fatherback', 'motherfront', 'motherback',
            'witnessonefront', 'witnessoneback', 'witnesstwofront', 'witnesstwoback',
            'proofbirthcertificate', 'proofseatnumber', 'proofsecondarycertificate',
        ];

        if (in_array($normalized, $knownDocumentKeys, true)) {
            return true;
        }

        if (is_array($value)) {
            foreach (['url', 'path', 'file_path', 'filePath', 'file', 'download_url'] as $pathKey) {
                if (isset($value[$pathKey]) && is_string($value[$pathKey]) && trim($value[$pathKey]) !== '') {
                    return true;
                }
            }
            return false;
        }

        if (!is_string($value)) {
            return false;
        }

        $path = trim($value);
        return str_contains($path, 'documents/')
            || preg_match('/^https?:\\/\\/.*\\.(jpg|jpeg|png|webp|gif|pdf)(\\?.*)?$/i', $path) === 1;
    }

    protected static function formatDocumentsAsHtml($documents): string
    {
        if (!is_array($documents)) {
            if (is_string($documents) && !empty($documents)) {
                $decoded = json_decode($documents, true);
                $documents = is_array($decoded) ? $decoded : [];
            } else {
                $documents = [];
            }
        }

        if (empty($documents)) {
            return '<p style="color: #6b7280;">لا توجد مستندات</p>';
        }

        $labels = [
            'identity_document' => 'وثيقة إثبات الهوية',
            'supporting_document' => 'المستند الداعم',
            'personal_photo' => 'الصورة الشخصية',
            'proof_birth_certificate' => 'شهادة الميلاد',
            'proof_seat_number' => 'رقم الجلوس',
            'proof_secondary_certificate' => 'شهادة الثانوية',
            'birth_report' => 'تقرير الولادة',
            'hospital_document' => 'إثبات المستشفى',
            'death_report' => 'تقرير الوفاة',
            'father_card_front' => 'بطاقة الأب (أمامي)',
            'father_card_back' => 'بطاقة الأب (خلفي)',
            'father_front' => 'هوية الأب (أمامي)',
            'father_back' => 'هوية الأب (خلفي)',
            'mother_front' => 'هوية الأم (أمامي)',
            'mother_back' => 'هوية الأم (خلفي)',
            'deceased_id_front' => 'هوية المتوفى (أمامي)',
            'deceased_id_back' => 'هوية المتوفى (خلفي)',
            'currentIdCardFront' => 'البطاقة الحالية (أمامي)',
            'currentIdCardBack' => 'البطاقة الشخصية الحالية – الوجه الخلفي',
            'currentIdCardFront' => 'البطاقة الشخصية الحالية – الوجه الأمامي',
            'personalPhoto' => 'الصورة الشخصية',
            'witness_one_front' => 'الشاهد الأول (أمامي)',
            'witness_one_back' => 'الشاهد الأول (خلفي)',
            'witness_two_front' => 'الشاهد الثاني (أمامي)',
            'witness_two_back' => 'الشاهد الثاني (خلفي)',
            'personal_photo_one' => 'الصورة الشخصية 1',
            'personal_photo_two' => 'الصورة الشخصية 2',
            'personal_photo' => 'الصورة الشخصية',
            'personalPhoto' => 'الصورة الشخصية',
            'baby_photo' => 'صورة المولود',
            'currentCard' => 'البطاقة العائلية الحالية',
            'marriage' => 'وثيقة الزواج',
            'marriage_document' => 'وثيقة الزواج',
            'marriage_divorce' => 'وثيقة الزواج/الطلاق',
            'headId' => 'هوية رب الأسرة',
            'residence_proof' => 'إثبات الإقامة',
            'birth_cert_front' => 'شهادة الميلاد (أمامي)',
            'birth_cert_back' => 'شهادة الميلاد (خلفي)',
            'passport' => 'جواز السفر',
            'supportingDocument' => 'مستند داعم',
            'special_case_report' => 'تقرير خاص',
        ];

        $html = '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px;">';

        foreach ($documents as $key => $doc) {
            $label = $labels[$key] ?? self::arabicVerificationLabel((string) $key);
            $url = null;

            if (is_array($doc)) {
                $path = $doc['url']
                    ?? $doc['path']
                    ?? $doc['file_path']
                    ?? $doc['filePath']
                    ?? $doc['file']
                    ?? $doc['download_url']
                    ?? null;
            } elseif (is_string($doc) && trim($doc) !== '') {
                $path = trim($doc);
            } else {
                $path = null;
            }

            if (!is_string($path) || trim($path) === '') continue;
            $path = trim($path);

            if (preg_match('/^https?:\/\//i', $path)) {
                $url = $path;
            } else {
                // يدعم المسارات المخزنة بصيغ: documents/... أو storage/documents/...
                $path = preg_replace('#^/?storage/app/public/#', '', $path);
                $path = preg_replace('#^/?storage/#', '', $path);
                $url = Storage::disk('public')->url(ltrim($path, '/'));
            }
            $extension = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?: $url, PATHINFO_EXTENSION));
            $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);

            $html .= '<div style="border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">';
            $html .= '<a href="' . e($url) . '" target="_blank" rel="noopener noreferrer" style="display: block;">';
            if ($isImage) {
                $html .= '<img src="' . e($url) . '" alt="' . e($label) . '" style="width: 100%; height: 180px; object-fit: contain; background:#f8fafc; display: block;">';
            } else {
                $html .= '<div style="height:180px;display:flex;align-items:center;justify-content:center;color:#475569;background:#f8fafc;font-weight:700;">فتح المستند المرفق</div>';
            }
            $html .= '</a>';
            $html .= '<div style="padding: 8px; text-align: center; font-size: 12px; font-weight: 600; color: #374151; background: #f9fafb;">' . e($label) . '</div>';
            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }


    protected static function formatDocumentVerifications($record): string
    {
        $verifications = DocumentVerification::query()
            ->where('service_request_id', $record->getKey())
            ->latest()
            ->get()
            ->unique('document_reference')
            ->values();

        if ($verifications->isEmpty()) {
            return '<div dir="rtl" style="padding:16px;border:1px dashed #d1d5db;border-radius:12px;color:#6b7280;text-align:center;">لم تُسجل نتائج فحص آلي لهذا الطلب حتى الآن.</div>';
        }

        $labels = [
            'proof_birth_certificate' => 'شهادة الميلاد', 'proof_seat_number' => 'إثبات رقم الجلوس',
            'proof_secondary_certificate' => 'شهادة الثانوية', 'birth_report' => 'تقرير الولادة',
            'hospital_document' => 'إثبات المستشفى', 'death_report' => 'تقرير الوفاة',
            'father_card_front' => 'بطاقة الأب – الوجه الأمامي', 'father_card_back' => 'بطاقة الأب – الوجه الخلفي',
            'father_front' => 'هوية الأب – الوجه الأمامي', 'father_back' => 'هوية الأب – الوجه الخلفي',
            'mother_front' => 'هوية الأم – الوجه الأمامي', 'mother_back' => 'هوية الأم – الوجه الخلفي',
            'deceased_id_front' => 'هوية المتوفى – الوجه الأمامي', 'deceased_id_back' => 'هوية المتوفى – الوجه الخلفي',
            'currentIdCardFront' => 'البطاقة الحالية – الوجه الأمامي', 'currentIdCardBack' => 'البطاقة الحالية – الوجه الخلفي',
            'witness_one_front' => 'هوية الشاهد الأول – الوجه الأمامي', 'witness_one_back' => 'هوية الشاهد الأول – الوجه الخلفي',
            'witness_two_front' => 'هوية الشاهد الثاني – الوجه الأمامي', 'witness_two_back' => 'هوية الشاهد الثاني – الوجه الخلفي',
            'personal_photo_one' => 'الصورة الشخصية الأولى', 'personal_photo_two' => 'الصورة الشخصية الثانية',
            'personal_photo' => 'الصورة الشخصية', 'personalPhoto' => 'الصورة الشخصية',
            'baby_photo' => 'صورة المولود', 'currentCard' => 'البطاقة العائلية الحالية',
            'marriage' => 'وثيقة الزواج', 'marriage_document' => 'وثيقة الزواج',
            'marriage_divorce' => 'وثيقة الزواج أو الطلاق', 'headId' => 'هوية رب الأسرة',
            'residence_proof' => 'إثبات الإقامة', 'passport' => 'جواز السفر',
            'supportingDocument' => 'مستند داعم', 'special_case_report' => 'تقرير الحالة الخاصة',
        ];

        $statuses = [
            'preliminary_checks_passed' => 'اجتاز الفحوصات الأولية',
            'review_required' => 'يتطلب مراجعة الموظف',
            'verified' => 'تم التحقق من المستند',
            'failed' => 'لم يجتز الفحص',
            'rejected' => 'مرفوض',
            'pending' => 'بانتظار الفحص',
            'processing' => 'جارٍ فحص المستند',
            'unknown' => 'فحص أولي — النتيجة غير حاسمة',
            'warning' => 'توجد ملاحظات تحتاج إلى مراجعة',
            'passed' => 'اجتاز الفحص',
        ];

        $html = '<div dir="rtl" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px;align-items:start;">';

        foreach ($verifications as $item) {
            $ref = (string) $item->document_reference;
            $label = $labels[$ref] ?? self::arabicVerificationLabel((string) ($item->document_type ?: $ref));
            $status = strtolower((string) ($item->status ?? 'unknown'));
            $statusLabel = $statuses[$status] ?? 'النتيجة تحتاج إلى مراجعة الموظف';
            $isGood = in_array($status, ['preliminary_checks_passed', 'verified', 'passed'], true);
            $isBad = in_array($status, ['failed', 'rejected'], true);
            $statusColor = $isGood ? '#15803d' : ($isBad ? '#b91c1c' : '#b45309');

            $html .= '<article style="border:1px solid #e5e7eb;border-radius:14px;padding:16px;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.05);">';
            $html .= '<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;flex-wrap:wrap;margin-bottom:14px;">';
            $html .= '<div style="font-size:15px;font-weight:800;color:#111827;">' . e($label) . '</div>';
            $html .= '<span style="display:inline-block;padding:5px 10px;border-radius:20px;background:' . e($statusColor) . '18;color:' . e($statusColor) . ';font-size:12px;font-weight:800;">' . e($statusLabel) . '</span>';
            $html .= '</div>';

            $html .= '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(125px,1fr));gap:8px;">';
            if ($item->mime_type) $html .= self::verificationInfoTile('نوع الملف', self::arabicMimeType((string) $item->mime_type));
            if ($item->file_size !== null) $html .= self::verificationInfoTile('حجم الملف', self::formatFileSize((int) $item->file_size));
            if ($item->image_width && $item->image_height) $html .= self::verificationInfoTile('أبعاد الصورة', (int) $item->image_width . ' × ' . (int) $item->image_height . ' بكسل');
            if ($item->created_at) $html .= self::verificationInfoTile('تاريخ الفحص', $item->created_at->format('Y/m/d – H:i'));
            $html .= '</div>';

            $checks = $item->checks;
            if (is_string($checks)) $checks = json_decode($checks, true) ?: [];
            if (is_array($checks) && $checks !== []) {
                $html .= '<div style="border-top:1px solid #e5e7eb;margin-top:14px;padding-top:12px;">';
                $html .= '<div style="font-size:13px;font-weight:800;color:#111827;margin-bottom:9px;">نتائج الفحص المهمة</div>';
                $html .= self::renderVerificationChecks($checks);
                $html .= '</div>';
            } else {
                $html .= '<p style="font-size:12px;color:#6b7280;margin-top:12px;">لا تتوفر تفاصيل إضافية لهذا الفحص.</p>';
            }
            $html .= '</article>';
        }

        return $html . '</div><div dir="rtl" style="font-size:12px;color:#6b7280;margin-top:14px;padding:10px 12px;background:#f9fafb;border-radius:9px;">تنبيه: نتائج الفحص آلية وأولية لمساعدة الموظف، ولا تثبت وحدها صحة المستند أو تزويره، ولا تُعد قراراً نهائياً بقبول الطلب أو رفضه.</div>';
    }

    protected static function verificationInfoTile(string $label, string $value): string
    {
        return '<div style="background:#f9fafb;border:1px solid #f3f4f6;border-radius:9px;padding:9px 10px;">'
            . '<div style="font-size:11px;color:#6b7280;margin-bottom:4px;">' . e($label) . '</div>'
            . '<div style="font-size:12px;font-weight:700;color:#374151;overflow-wrap:anywhere;">' . e($value) . '</div></div>';
    }

    protected static function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' ميجابايت';
        if ($bytes >= 1024) return number_format($bytes / 1024, 1) . ' كيلوبايت';
        return number_format($bytes) . ' بايت';
    }

    protected static function arabicMimeType(string $mime): string
    {
        $types = [
            'image/jpeg' => 'صورة JPEG', 'image/png' => 'صورة PNG', 'image/webp' => 'صورة WebP',
            'application/pdf' => 'ملف PDF', 'image/gif' => 'صورة GIF',
        ];
        return $types[$mime] ?? 'ملف مرفق';
    }

    protected static function arabicVerificationLabel(string $key): string
    {
        $labels = [
            'sha256' => 'بصمة الملف الرقمية', 'file_integrity' => 'سلامة الملف',
            'mime_type' => 'نوع الملف', 'file_size' => 'حجم الملف',
            'image_readability' => 'إمكانية قراءة الصورة', 'image_dimensions' => 'أبعاد الصورة',
            'image_quality' => 'جودة الصورة', 'quality' => 'جودة الصورة',
            'blur' => 'وضوح الصورة', 'brightness' => 'إضاءة الصورة', 'contrast' => 'تباين الصورة',
            'resolution' => 'دقة الصورة', 'width' => 'العرض', 'height' => 'الارتفاع',
            'ocr' => 'استخراج النصوص من الصورة', 'ocr_text' => 'النصوص المستخرجة',
            'ocr_confidence' => 'دقة قراءة النصوص', 'qr' => 'فحص رمز الاستجابة السريعة',
            'qr_verification' => 'فحص رمز الاستجابة السريعة', 'qr_code' => 'رمز الاستجابة السريعة',
            'mrz' => 'منطقة القراءة الآلية بالجواز', 'mrz_verification' => 'فحص بيانات الجواز',
            'mrz_valid' => 'صلاحية بيانات قراءة الجواز', 'structure_valid' => 'سلامة بنية البيانات',
            'face_match' => 'مطابقة الوجه', 'face_matching' => 'مطابقة الوجه',
            'duplicate' => 'فحص التكرار', 'duplicate_detection' => 'فحص المستندات المكررة',
            'duplicate_detected' => 'اكتشاف مستند مكرر', 'forgery' => 'مؤشرات التلاعب',
            'forgery_detection' => 'فحص مؤشرات التلاعب', 'forgery_indicators' => 'مؤشرات التلاعب والتزوير',
            'risk' => 'تقييم المخاطر', 'risk_score' => 'درجة المخاطر', 'risk_level' => 'مستوى المخاطر',
            'ai_risk_assessment' => 'التقييم الأولي للمخاطر',
            'cross_document_matching' => 'مطابقة البيانات بين المستندات',
            'security_features' => 'فحص العلامات الأمنية', 'official_database' => 'التحقق من قاعدة البيانات الرسمية',
            'document_type' => 'نوع المستند', 'status' => 'نتيجة الفحص',
            'passed' => 'اجتياز الفحص', 'valid' => 'صحة البيانات', 'is_valid' => 'صحة البيانات',
            'message' => 'خلاصة الفحص', 'errors' => 'الملاحظات والأخطاء',
            'warnings' => 'تنبيهات', 'details' => 'تفاصيل الفحص',
            'checks' => 'الفحوصات المنفذة', 'score' => 'التقييم', 'detected' => 'نتيجة الاكتشاف',
            'matches' => 'نتائج المطابقة', 'extracted_data' => 'البيانات المستخرجة', 'name' => 'الاسم',
            'birth_date' => 'تاريخ الميلاد', 'document_number' => 'رقم الوثيقة',
        ];
        $normalized = strtolower(trim(preg_replace('/([a-z])([A-Z])/', '$1_$2', $key) ?? $key));
        return $labels[$normalized] ?? 'تفصيل الفحص';
    }

    protected static function renderVerificationChecks(array $checks): string
    {
        $checkLabels = [
            'image_readability' => 'إمكانية قراءة الصورة',
            'file_integrity' => 'سلامة الملف ونوعه',
            'image_dimensions' => 'مناسبة أبعاد الصورة',
            'image_quality' => 'جودة الصورة',
            'duplicate_detection' => 'فحص التكرار',
            'ocr' => 'قراءة النصوص من الصورة',
            'qr_verification' => 'فحص رمز الاستجابة السريعة',
            'mrz_verification' => 'فحص بيانات الجواز',
            'forgery_detection' => 'مؤشرات التلاعب بالصورة',
            'face_matching' => 'مطابقة الوجه',
            'cross_document_matching' => 'مطابقة البيانات بين المستندات',
            'security_features' => 'العلامات الأمنية',
            'official_database' => 'التحقق الرسمي',
            'ai_risk_assessment' => 'التقييم الأولي للمخاطر',
        ];
        $statusLabels = [
            'passed' => 'ناجح', 'success' => 'ناجح', 'verified' => 'تم التحقق',
            'failed' => 'لم يجتز الفحص', 'error' => 'تعذر الفحص',
            'warning' => 'يحتاج إلى مراجعة', 'review_required' => 'يتطلب مراجعة الموظف',
            'unavailable' => 'غير متاح حالياً', 'not_applicable' => 'لا ينطبق على هذا المستند',
            'unknown' => 'النتيجة غير حاسمة', 'pending' => 'بانتظار الفحص',
            'processing' => 'جارٍ الفحص', 'valid' => 'صحيح', 'invalid' => 'غير صحيح',
            'high' => 'مرتفع', 'medium' => 'متوسط', 'low' => 'منخفض',
            'undetermined' => 'غير محدد', 'clear' => 'واضح', 'blurry' => 'غير واضح',
            'detected' => 'تم الاكتشاف', 'not_detected' => 'لم يتم الاكتشاف',
            'match' => 'متطابق', 'matched' => 'متطابق', 'no_match' => 'غير متطابق',
            'true' => 'نعم', 'false' => 'لا',
        ];
        $detailLabels = [
            'message' => 'النتيجة', 'brightness' => 'مستوى الإضاءة',
            'contrast' => 'مستوى التباين', 'width' => 'العرض', 'height' => 'الارتفاع',
            'structure_valid' => 'سلامة بنية البيانات', 'risk_level' => 'مستوى المخاطر',
            'risk_score' => 'درجة المخاطر', 'duplicate_detected' => 'هل المستند مكرر؟',
            'matches' => 'نتائج المطابقة', 'warnings' => 'التنبيهات', 'errors' => 'الملاحظات',
        ];

        $rows = [];
        foreach ($checks as $key => $check) {
            if (!is_array($check)) {
                continue;
            }
            $normalizedKey = strtolower((string) $key);
            $label = $checkLabels[$normalizedKey] ?? self::arabicVerificationLabel((string) $key);
            $status = strtolower((string) ($check['status'] ?? ''));
            $message = $check['message'] ?? $check['label'] ?? null;

            // لا نعرض المعرفات والبصمات ودرجات الثقة الخام أو بيانات الربط الداخلية.
            $details = [];
            foreach ($check as $detailKey => $detailValue) {
                $detailKey = strtolower((string) $detailKey);
                if (in_array($detailKey, [
                    'status', 'message', 'label', 'verification_id', 'service_request_id',
                    'user_id', 'document_reference', 'sha256', 'confidence',
                    'official_verification', 'server_status', 'risk_assessment',
                    'raw', 'raw_response', 'ocr_text', 'extracted_data',
                ], true) || $detailValue === null || $detailValue === '') {
                    continue;
                }
                if (!array_key_exists($detailKey, $detailLabels)) {
                    continue;
                }
                if (is_bool($detailValue)) {
                    $value = $detailValue ? 'نعم' : 'لا';
                } elseif (is_scalar($detailValue)) {
                    $raw = trim((string) $detailValue);
                    $value = $statusLabels[strtolower($raw)] ?? $raw;
                } else {
                    continue;
                }
                $details[] = $detailLabels[$detailKey] . ': ' . $value;
            }

            $statusText = $statusLabels[$status] ?? ($status !== '' ? 'تحتاج إلى مراجعة' : '');
            $summary = is_scalar($message) ? trim((string) $message) : '';
            // بعض الفحوص تعيد رسالة عربية مباشرة داخل label بدل message.
            if ($summary === '' && isset($check['label']) && is_string($check['label'])) {
                $summary = $check['label'];
            }
            $content = array_filter(array_merge([$statusText, $summary], $details), fn ($v) => is_string($v) && $v !== '');
            $content = array_values(array_unique($content));
            if ($content === []) {
                continue;
            }

            $color = in_array($status, ['passed', 'success', 'verified'], true)
                ? '#15803d'
                : (in_array($status, ['failed', 'error'], true) ? '#b91c1c' : '#92400e');
            $rows[] = '<div style="padding:11px 12px;background:#f9fafb;border:1px solid #e5e7eb;border-right:4px solid ' . $color . ';border-radius:9px;">'
                . '<div style="font-size:12px;font-weight:800;color:#374151;margin-bottom:5px;">' . e($label) . '</div>'
                . '<div style="font-size:12px;line-height:1.8;color:#4b5563;">' . e(implode(' — ', $content)) . '</div>'
                . '</div>';
        }

        if ($rows === []) {
            return '<p style="font-size:12px;color:#6b7280;margin:0;">تم تسجيل نتيجة الفحص، لكن لا توجد تفاصيل إضافية قابلة للعرض.</p>';
        }

        return '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:9px;">' . implode('', $rows) . '</div>';
    }

}
