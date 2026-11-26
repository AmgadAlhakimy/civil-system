<?php

namespace App\Filament\Resources\ServiceRequests\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use App\Models\DocumentVerification;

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
                        KeyValueEntry::make('data_display')
                            ->label('')
                            ->state(fn ($record) => self::formatData($record->data))
                            ->columnSpanFull(),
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
                            ->state(fn ($record) => self::formatDocumentsAsHtml($record->documents))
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
            'fullName' => 'الاسم الكامل',
            'firstName' => 'الاسم الأول',
            'fatherName' => 'اسم الأب',
            'grandfatherName' => 'اسم الجد',
            'familyName' => 'اللقب',
            'cardNumber' => 'رقم البطاقة',
            'nationalId' => 'الرقم الوطني',
            'phone' => 'رقم الهاتف',
            'email' => 'البريد الإلكتروني',
            'gender' => 'الجنس',
            'birthDate' => 'تاريخ الميلاد',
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
            'branchName' => 'الفرع',
            'reason' => 'سبب التجديد',
            'job' => 'المهنة',
            'notes' => 'ملاحظات',
            'deceasedName' => 'اسم المتوفى',
            'deathDate' => 'تاريخ الوفاة',
            'deathPlace' => 'مكان الوفاة',
            'deathCase' => 'حالة الوفاة',
            'applicantName' => 'اسم مقدم الطلب',
            'relationship' => 'صلة القرابة',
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
            'branchId',
        ];

        $result = [];

        foreach ($data as $key => $value) {
            if (in_array($key, $exclude, true)) continue;

            $label = $labels[$key] ?? $key;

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
                    $result[$label] = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                }
            } elseif (is_bool($value)) {
                $result[$label] = $value ? 'نعم' : 'لا';
            } else {
                $val = (string) ($value ?? '—');
                $result[$label] = $val === '' ? '—' : $val;
            }
        }

        return empty($result) ? ['—' => 'لا توجد بيانات'] : $result;
    }

    /**
     * ✅ تحويل documents إلى HTML يعرض الصور مباشرة
     */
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
            'currentIdCardBack' => 'البطاقة الحالية (خلفي)',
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
            $label = $labels[$key] ?? $key;
            $url = null;

            if (is_array($doc) && isset($doc['url'])) {
                $url = $doc['url'];
            } elseif (is_string($doc) && !empty($doc)) {
                $url = $doc;
            }

            if (!$url) continue;

            $html .= '<div style="border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">';
            $html .= '<a href="' . e($url) . '" target="_blank" style="display: block;">';
            $html .= '<img src="' . e($url) . '" alt="' . e($label) . '" style="width: 100%; height: 180px; object-fit: cover; display: block;" onerror="this.style.display=\'none\'; this.parentElement.innerHTML=\'<div style=&quot;height:180px;display:flex;align-items:center;justify-content:center;color:#9ca3af;font-size:12px;&quot;>تعذر تحميل الصورة</div>\';">';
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
            'proof_birth_certificate' => 'شهادة الميلاد', 'proof_seat_number' => 'رقم الجلوس',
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
            'review_required' => 'يتطلب مراجعة الموظف', 'verified' => 'تم التحقق من المستند',
            'failed' => 'لم يجتز الفحص', 'rejected' => 'مرفوض',
            'pending' => 'بانتظار الفحص', 'processing' => 'جارٍ فحص المستند',
            'unknown' => 'الحالة غير محددة',
        ];

        $html = '<div dir="rtl" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px;align-items:start;">';

        foreach ($verifications as $item) {
            $ref = (string) $item->document_reference;
            $label = $labels[$ref] ?? self::arabicVerificationLabel($item->document_type ?: $ref);
            $status = (string) ($item->status ?? 'unknown');
            $isGood = in_array($status, ['preliminary_checks_passed', 'verified'], true);
            $isBad = in_array($status, ['failed', 'rejected'], true);
            $statusColor = $isGood ? '#15803d' : ($isBad ? '#b91c1c' : '#b45309');

            $html .= '<article style="border:1px solid #e5e7eb;border-radius:14px;padding:16px;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.05);">';
            $html .= '<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;flex-wrap:wrap;margin-bottom:14px;">';
            $html .= '<div style="font-size:15px;font-weight:800;color:#111827;">' . e($label) . '</div>';
            $html .= '<span style="display:inline-block;padding:5px 10px;border-radius:20px;background:' . e($statusColor) . '18;color:' . e($statusColor) . ';font-size:12px;font-weight:800;">' . e($statuses[$status] ?? 'حالة فحص أخرى') . '</span>';
            $html .= '</div>';

            $html .= '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(125px,1fr));gap:8px;">';
            if ($item->mime_type) $html .= self::verificationInfoTile('صيغة الملف', self::arabicMimeType((string) $item->mime_type));
            if ($item->file_size !== null) $html .= self::verificationInfoTile('حجم الملف', self::formatFileSize((int) $item->file_size));
            if ($item->image_width && $item->image_height) $html .= self::verificationInfoTile('أبعاد الصورة', (int) $item->image_width . ' × ' . (int) $item->image_height . ' بكسل');
            if ($item->created_at) $html .= self::verificationInfoTile('تاريخ الفحص', $item->created_at->format('Y/m/d – H:i'));
            $html .= '</div>';

            $checks = $item->checks;
            if (is_string($checks)) $checks = json_decode($checks, true) ?: [];
            if (is_array($checks) && $checks !== []) {
                $html .= '<div style="border-top:1px solid #e5e7eb;margin-top:14px;padding-top:12px;">';
                $html .= '<div style="font-size:13px;font-weight:800;color:#111827;margin-bottom:9px;">أهم نتائج الفحص</div>';
                $html .= self::renderVerificationChecks($checks);
                $html .= '</div>';
            } else {
                $html .= '<p style="font-size:12px;color:#6b7280;margin-top:12px;">لا تتوفر تفاصيل إضافية لهذا الفحص.</p>';
            }
            $html .= '</article>';
        }

        return $html . '</div><div dir="rtl" style="font-size:12px;color:#6b7280;margin-top:14px;padding:10px 12px;background:#f9fafb;border-radius:9px;">تنبيه: نتائج الفحص الآلي مساعدة فقط، ولا تُعد قراراً نهائياً بقبول الطلب أو رفضه. يجب على الموظف مراجعة المستند الأصلي والتحقق من بياناته.</div>';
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
            'image_quality' => 'جودة الصورة', 'quality' => 'تقييم الجودة',
            'blur' => 'وضوح الصورة', 'brightness' => 'إضاءة الصورة',
            'resolution' => 'دقة الصورة', 'width' => 'العرض', 'height' => 'الارتفاع',
            'ocr' => 'استخراج النصوص من الصورة', 'ocr_text' => 'النصوص المستخرجة',
            'ocr_confidence' => 'دقة قراءة النصوص', 'qr' => 'فحص رمز الاستجابة السريعة',
            'qr_code' => 'رمز الاستجابة السريعة', 'mrz' => 'منطقة القراءة الآلية بالجواز',
            'mrz_valid' => 'صلاحية بيانات قراءة الجواز', 'face_match' => 'مطابقة الوجه',
            'face_matching' => 'مطابقة الوجه', 'duplicate' => 'فحص التكرار',
            'duplicate_detected' => 'اكتشاف مستند مكرر', 'forgery' => 'مؤشرات التلاعب',
            'forgery_indicators' => 'مؤشرات التلاعب والتزوير', 'risk' => 'تقييم المخاطر',
            'risk_score' => 'درجة المخاطر', 'risk_level' => 'مستوى المخاطر',
            'cross_document_matching' => 'مطابقة البيانات بين المستندات',
            'document_type' => 'نوع المستند', 'status' => 'نتيجة الفحص',
            'passed' => 'اجتاز الفحص', 'valid' => 'صحيح', 'is_valid' => 'صحة البيانات',
            'message' => 'ملاحظات الفحص', 'errors' => 'الملاحظات والأخطاء',
            'warnings' => 'تنبيهات', 'details' => 'تفاصيل إضافية',
            'checks' => 'الفحوصات المنفذة', 'confidence' => 'مستوى الثقة',
            'score' => 'التقييم', 'detected' => 'تم الاكتشاف', 'matches' => 'نتائج المطابقة',
            'extracted_data' => 'البيانات المستخرجة', 'name' => 'الاسم',
            'birth_date' => 'تاريخ الميلاد', 'document_number' => 'رقم الوثيقة',
        ];
        $normalized = strtolower(trim($key));
        if (isset($labels[$normalized])) return $labels[$normalized];
        return 'تفصيل إضافي';
    }

    protected static function renderVerificationChecks(array $checks): string
    {
        // نعرض المؤشرات التي تساعد الموظف على اتخاذ قرار المراجعة فقط،
        // ونتجاهل النصوص الخام والبيانات التقنية والتفاصيل غير الضرورية.
        $important = [
            'status' => 'حالة الفحص',
            'passed' => 'اجتياز الفحص',
            'valid' => 'صحة البيانات',
            'is_valid' => 'صحة البيانات',
            'image_quality' => 'جودة الصورة',
            'quality' => 'جودة الصورة',
            'blur' => 'وضوح الصورة',
            'brightness' => 'إضاءة الصورة',
            'resolution' => 'دقة الصورة',
            'ocr_confidence' => 'دقة قراءة النصوص',
            'mrz_valid' => 'صحة بيانات الجواز المقروءة آلياً',
            'face_match' => 'مطابقة الوجه',
            'face_matching' => 'مطابقة الوجه',
            'duplicate_detected' => 'هل المستند مكرر؟',
            'forgery' => 'مؤشرات التلاعب',
            'forgery_indicators' => 'مؤشرات التلاعب',
            'risk_level' => 'مستوى المخاطر',
            'risk_score' => 'درجة المخاطر',
            'cross_document_matching' => 'تطابق البيانات بين المستندات',
            'warnings' => 'تنبيهات مهمة',
            'errors' => 'ملاحظات تتطلب الانتباه',
            'message' => 'خلاصة الفحص',
        ];

        $translations = [
            'passed' => 'اجتاز الفحص', 'failed' => 'لم يجتز الفحص',
            'success' => 'ناجح', 'error' => 'يوجد خطأ', 'warning' => 'تنبيه',
            'valid' => 'صحيح', 'invalid' => 'غير صحيح',
            'true' => 'نعم', 'false' => 'لا',
            'high' => 'مرتفع', 'medium' => 'متوسط', 'low' => 'منخفض',
            'clear' => 'واضح', 'blurry' => 'غير واضح',
            'detected' => 'تم الاكتشاف', 'not_detected' => 'لم يتم الاكتشاف',
            'review_required' => 'يتطلب مراجعة الموظف',
            'not_available' => 'غير متوفر', 'match' => 'متطابق',
            'matched' => 'متطابق', 'no_match' => 'غير متطابق',
        ];

        $rows = [];
        $collect = function (array $items) use (&$collect, &$rows, $important, $translations): void {
            foreach ($items as $key => $value) {
                $normalized = strtolower((string) $key);

                if (is_array($value)) {
                    // نبحث داخل المجموعات المتداخلة عن المؤشرات المهمة فقط.
                    $collect($value);
                    continue;
                }

                if (!array_key_exists($normalized, $important) || $value === null || $value === '') {
                    continue;
                }

                if (is_bool($value)) {
                    $display = $value ? 'نعم' : 'لا';
                } elseif (is_scalar($value)) {
                    $raw = trim((string) $value);
                    $display = $translations[strtolower($raw)] ?? $raw;
                } else {
                    continue;
                }

                if ($display !== '') {
                    $rows[$normalized] = [
                        'label' => $important[$normalized],
                        'value' => $display,
                    ];
                }
            }
        };

        $collect($checks);

        if ($rows === []) {
            return '<p style="font-size:12px;color:#6b7280;margin:0;">لا توجد مؤشرات مهمة متاحة في نتيجة هذا الفحص.</p>';
        }

        $html = '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:8px;">';
        foreach ($rows as $row) {
            $html .= '<div style="display:flex;flex-direction:column;gap:5px;padding:10px 12px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:9px;">'
                . '<strong style="font-size:12px;color:#4b5563;">' . e($row['label']) . '</strong>'
                . '<span style="font-size:13px;font-weight:700;color:#111827;overflow-wrap:anywhere;" dir="auto">' . e($row['value']) . '</span>'
                . '</div>';
        }

        return $html . '</div>';
    }

}
