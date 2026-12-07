<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <style>
        @font-face {
            font-family: 'CardArabic';
            src: url("{{ str_replace('\\', '/', public_path('fonts/tahoma.ttf')) }}") format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'CardArabic';
            src: url("{{ str_replace('\\', '/', public_path('fonts/tahomabd.ttf')) }}") format('truetype');
            font-weight: bold;
            font-style: normal;
        }

        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 274mm;
            margin: 0;
            padding: 0;
            direction: ltr;
            font-family: 'CardArabic', sans-serif;
            color: #1e293b;
            text-align: right;
            background: #ffffff;
        }

        table {
            direction: ltr;
            border-collapse: collapse;
        }

        .page-center-wrapper {
            display: table;
            width: 100%;
            height: 274mm;
            table-layout: fixed;
        }

        .page-center-cell {
            display: table-cell;
            width: 100%;
            height: 274mm;
            vertical-align: middle;
            text-align: center;
        }

        .sheet {
            width: 176mm;
            margin: 0 auto;
            border: 1.5px solid #2b4c6f;
            border-radius: 3mm;
            background: #f8fafc;
            padding: 3mm;
            position: relative;
            text-align: right;
            page-break-inside: avoid;
        }

        .sheet-watermark {
            position: absolute;
            top: 36mm;
            left: 52mm;
            width: 72mm;
            height: auto;
            opacity: 0.05;
            z-index: 0;
        }

        .sheet-content {
            position: relative;
            z-index: 2;
        }

        .top-banner {
            width: 100%;
            border-bottom: 2px solid #2b4c6f;
            padding-bottom: 1.8mm;
            margin-bottom: 2mm;
        }

        .banner-logo-cell {
            width: 20%;
            text-align: left;
            vertical-align: middle;
        }

        .banner-logo {
            width: 24mm;
            height: 13mm;
        }

        .banner-title-cell {
            width: 44%;
            text-align: center;
            vertical-align: middle;
        }

        .doc-main-title {
            font-size: 14px;
            font-weight: bold;
            color: #1e3a5f;
            line-height: 1.2;
        }

        .doc-sub-badge {
            display: inline-block;
            margin-top: 0.6mm;
            padding: 0.3mm 2.5mm;
            background: #e2e8f0;
            border: 1px solid #cbd5e1;
            border-radius: 1.5mm;
            font-size: 8px;
            font-weight: bold;
            color: #334155;
        }

        .banner-gov-cell {
            width: 36%;
            text-align: center;
            vertical-align: middle;
        }

        .gov-line-1 {
            font-size: 10px;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.15;
        }

        .gov-line-2 {
            font-size: 9px;
            font-weight: bold;
            color: #1e293b;
            line-height: 1.15;
        }

        .gov-line-3 {
            font-size: 7.8px;
            font-weight: bold;
            color: #334155;
            line-height: 1.15;
        }

        .meta-strip {
            width: 100%;
            margin-bottom: 2mm;
            background: #eef3f8;
            border: 1px solid #cbd5e1;
            border-radius: 2mm;
        }

        .meta-strip td {
            padding: 1.1mm 2mm;
            vertical-align: middle;
            text-align: center;
        }

        .meta-box-title {
            font-size: 7.8px;
            font-weight: bold;
            color: #475569;
            line-height: 1.2;
            text-align: center;
        }

        .meta-box-value {
            font-size: 10px;
            font-weight: bold;
            color: #1e3a5f;
            line-height: 1.25;
            text-align: center;
            margin-top: 0.3mm;
        }

        .meta-divider {
            border-right: 1px solid #cbd5e1;
        }

        .head-section {
            width: 100%;
            margin-bottom: 2.2mm;
            border: 1px solid #cbd5e1;
            border-radius: 2mm;
            background: #ffffff;
        }

        .head-photo-td {
            width: 22mm;
            padding: 1.8mm;
            vertical-align: top;
            text-align: center;
            border-right: 1px solid #e2e8f0;
        }

        .photo-box {
            width: 18mm;
            height: 22mm;
            object-fit: cover;
            border-radius: 1.5mm;
            border: 1px solid #94a3b8;
            display: block;
            margin: 0 auto;
        }

        .photo-placeholder {
            width: 18mm;
            height: 22mm;
            border: 1px dashed #94a3b8;
            border-radius: 1.5mm;
            text-align: center;
            line-height: 22mm;
            color: #64748b;
            font-size: 7.5px;
            background: #f1f5f9;
            margin: 0 auto;
        }

        .photo-caption {
            margin-top: 0.6mm;
            font-size: 7px;
            font-weight: bold;
            color: #475569;
        }

        .head-details-td {
            padding: 1.6mm 2.2mm;
            vertical-align: top;
        }

        .section-header-bar {
            background: #2b4c6f;
            color: #ffffff;
            font-size: 8.8px;
            font-weight: bold;
            padding: 0.9mm 2mm;
            border-radius: 1.5mm;
            margin-bottom: 1.5mm;
            text-align: right;
        }

        .info-grid {
            width: 100%;
        }

        .info-grid td {
            padding: 0.65mm 0.8mm;
            font-size: 8.6px;
            line-height: 1.2;
            vertical-align: middle;
            border-bottom: 1px dotted #e2e8f0;
        }

        .info-grid tr:last-child td {
            border-bottom: none;
        }

        .info-val {
            font-weight: bold;
            color: #0f172a;
            text-align: right;
        }

        .info-lbl {
            width: 28%;
            font-weight: bold;
            color: #475569;
            text-align: right;
            white-space: nowrap;
        }

        .dates-section {
            width: 100%;
            margin-bottom: 2.2mm;
            border: 1px solid #cbd5e1;
            border-radius: 2mm;
            background: #ffffff;
        }

        .dates-section td {
            padding: 1mm 1.5mm;
            font-size: 8.4px;
            line-height: 1.15;
            vertical-align: middle;
            border-right: 1px solid #e2e8f0;
        }

        .dates-section td:first-child {
            border-right: none;
        }

        .date-box-lbl {
            font-size: 7.5px;
            font-weight: bold;
            color: #64748b;
            text-align: center;
        }

        .date-box-val {
            font-size: 8.8px;
            font-weight: bold;
            color: #0f172a;
            text-align: center;
            margin-top: 0.3mm;
        }

        .members-section {
            width: 100%;
            margin-bottom: 2mm;
        }

        .members-table {
            width: 100%;
            background: #ffffff;
            border: 1px solid #cbd5e1;
        }

        .members-table th {
            background: #e2e8f0;
            color: #1e3a5f;
            font-size: 7.8px;
            font-weight: bold;
            padding: 0.9mm 1mm;
            border: 1px solid #cbd5e1;
            text-align: right;
        }

        .members-table td {
            font-size: 7.6px;
            font-weight: bold;
            color: #1e293b;
            padding: 0.7mm 1mm;
            border: 1px solid #cbd5e1;
            text-align: right;
            line-height: 1.15;
            vertical-align: middle;
        }

        .members-table th.col-center,
        .members-table td.col-center {
            text-align: center;
        }

        .members-table tr:nth-child(even) td {
            background: #f8fafc;
        }

        .member-photo {
            width: 6.5mm;
            height: 8mm;
            object-fit: cover;
            border-radius: 0.8mm;
            border: 1px solid #cbd5e1;
            display: block;
            margin: 0 auto;
        }

        .member-photo-empty {
            width: 6.5mm;
            height: 8mm;
            border: 1px dashed #cbd5e1;
            border-radius: 0.8mm;
            text-align: center;
            line-height: 8mm;
            font-size: 6.5px;
            color: #64748b;
            background: #f1f5f9;
            margin: 0 auto;
        }

        .empty-members {
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 2mm;
            padding: 2mm;
            text-align: center;
            font-size: 8.2px;
            font-weight: bold;
            color: #64748b;
        }

        .notes-box {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-right: 3.5px solid #2b4c6f;
            border-radius: 1.5mm;
            background: #f1f5f9;
            padding: 1.3mm 2mm;
            margin-bottom: 1.8mm;
            text-align: right;
        }

        .notes-table {
            width: 100%;
        }

        .notes-table td {
            text-align: right;
            font-size: 7.6px;
            font-weight: bold;
            color: #334155;
            line-height: 1.25;
            padding: 0.25mm 0;
        }

        .doc-footer {
            width: 100%;
            border-top: 1px solid #cbd5e1;
            padding-top: 1mm;
        }

        .doc-footer td {
            font-size: 7.8px;
            font-weight: bold;
            color: #475569;
            vertical-align: middle;
        }

        .footer-left {
            text-align: left;
        }

        .footer-right {
            text-align: right;
        }
    </style>
    <title></title>
</head>

<body>

@php
    use ArPHP\I18N\Arabic;

    $arabic = new Arabic();

    $shapeArabic = function (mixed $text) use ($arabic): string {
        if ($text === null || $text === '') {
            return '-';
        }

        $text = (string) $text;

        if (! preg_match('/[\x{0600}-\x{06FF}]/u', $text)) {
            return $text;
        }

        return $arabic->utf8Glyphs($text);
    };

    $translateRelation = function (mixed $relation): string {
        if ($relation === null || trim((string) $relation) === '') {
            return '-';
        }

        $raw = trim((string) $relation);
        $key = strtolower($raw);

        $map = [
            'head' => 'رب الأسرة',
            'husband' => 'زوج',
            'wife' => 'زوجة',
            'spouse' => 'زوج / زوجة',
            'son' => 'ابن',
            'daughter' => 'ابنة',
            'child' => 'ابن / ابنة',
            'father' => 'أب',
            'mother' => 'أم',
            'parent' => 'والد / والدة',
            'brother' => 'أخ',
            'sister' => 'أخت',
            'sibling' => 'أخ / أخت',
            'grandfather' => 'جد',
            'grandmother' => 'جدة',
            'grandson' => 'حفيد',
            'granddaughter' => 'حفيدة',
            'uncle' => 'عم / خال',
            'aunt' => 'عمة / خالة',
            'nephew' => 'ابن أخ / ابن أخت',
            'niece' => 'ابنة أخ / ابنة أخت',
            'cousin' => 'ابن عم / ابن خال',
            'other' => 'أخرى',
        ];

        return $map[$key] ?? $raw;
    };

    $formatDate = function (mixed $date): ?string {
        if ($date instanceof \DateTimeInterface) {
            return $date->format('Y/m/d');
        }

        if (filled($date)) {
            return (string) $date;
        }

        return null;
    };

    $toDataUri = function (?string $path): ?string {
        if (! $path || ! is_file($path)) {
            return null;
        }

        $mime = mime_content_type($path);

        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/gif'], true)) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    };

    $buildFullName = function ($person): string {
        if (! $person) {
            return '';
        }

        return collect([
            $person->first_name ?? null,
            $person->father_name ?? null,
            $person->middle_name ?? null,
            $person->last_name ?? null,
        ])
            ->filter(fn ($value) => filled($value))
            ->join(' ');
    };

    $head = $familyCard->head;
    $headCitizen = $head?->citizen ?? $head;

    $headFullNameRaw = $buildFullName($headCitizen)
        ?: ($familyCard->head_name ?? $familyCard->family_name ?? '');
    $headFullName = $shapeArabic($headFullNameRaw);

    $familyNameRaw = $familyCard->family_name
        ?? $headCitizen?->last_name
        ?? $head?->last_name
        ?? '';
    $familyName = filled($familyNameRaw) ? $shapeArabic($familyNameRaw) : '-';

    $cardNumber = $familyCard->card_number;

    $headPhone = $headCitizen?->phone
        ?? $head?->phone
        ?? $familyCard->phone
        ?? null;

    $rawAddress = $familyCard->address
        ?? $headCitizen?->address
        ?? $head?->address
        ?? null;
    $address = filled($rawAddress) ? $shapeArabic($rawAddress) : '-';

    $membersCollection = collect($familyCard->members ?? []);
    $membersCount = $familyCard->members_count
        ?? ($membersCollection->count() > 0 ? $membersCollection->count() : null);

    $defaultPhotoData = $toDataUri(public_path('images/default-citizen.png'));

    $photoField = $headCitizen?->photo ?? $head?->photo ?? null;
    $photoPath = $photoField
        ? storage_path('app/public/' . $photoField)
        : null;

    $photoData = $toDataUri($photoPath) ?? $defaultPhotoData;

    $rawIssuePlace = $familyCard->branch?->name
        ?? $familyCard->branch?->title
        ?? null;

    $issuePlace = filled($rawIssuePlace)
        ? $shapeArabic($rawIssuePlace)
        : (filled($authority ?? null) ? $authority : $shapeArabic('مصلحة الأحوال المدنية والسجل المدني'));

    $issueDate = $formatDate($familyCard->issue_date) ?? '-';
    $expiryDate = $formatDate($familyCard->expiry_date) ?? '-';

    $statusText = match ($familyCard->status) {
        'active' => $shapeArabic('سارية'),
        'pending' => $shapeArabic('قيد الانتظار'),
        'expired' => $shapeArabic('منتهية'),
        'rejected' => $shapeArabic('مرفوضة'),
        'cancelled' => $shapeArabic('ملغاة'),
        'lost' => $shapeArabic('مفقودة'),
        'damaged' => $shapeArabic('تالفة'),
        default => $shapeArabic('غير محدد'),
    };

    $barcodeReference = $familyCard->barcode_reference ?? $cardNumber;
    $controlNumber = '645120';

    $frontLogoPath = public_path('images/front-logo.png');
    $frontLogoData = $toDataUri($frontLogoPath);

    $repText = $shapeArabic('الجمهورية اليمنية');
    $minText = $shapeArabic('وزارة الداخلية');
    $authText = $shapeArabic('مصلحة الأحوال المدنية والسجل المدني');
    $docTitle = $shapeArabic('البطاقة العائلية');
    $docBadge = $shapeArabic('سجل الأسرة الرسمي');

    $cardNumberLabel = $shapeArabic('رقم البطاقة العائلية');
    $statusLabel = $shapeArabic('حالة البطاقة');
    $membersCountLabel = $shapeArabic('عدد الأفراد');

    $headSectionTitle = $shapeArabic('بيانات رب الأسرة والبطاقة');
    $photoCaption = $shapeArabic('صورة رب الأسرة');
    $photoPlaceholder = $shapeArabic('صورة');

    $headNameLabel = $shapeArabic('اسم رب الأسرة');
    $familyNameLabel = $shapeArabic('اسم الأسرة');
    $addressLabel = $shapeArabic('العنوان السكني');
    $phoneLabel = $shapeArabic('رقم الهاتف');

    $issuePlaceLabel = $shapeArabic('جهة الإصدار');
    $issueDateLabel = $shapeArabic('تاريخ الإصدار');
    $expiryDateLabel = $shapeArabic('تاريخ الانتهاء');

    $membersSectionTitle = $shapeArabic('بيانات أفراد الأسرة المسجلين');
    $colIndexLabel = $shapeArabic('م');
    $colPhotoLabel = $shapeArabic('الصورة');
    $colNameLabel = $shapeArabic('الاسم الكامل');
    $colRelationLabel = $shapeArabic('صلة القرابة');
    $colGenderLabel = $shapeArabic('الجنس');
    $colBirthDateLabel = $shapeArabic('تاريخ الميلاد');
    $emptyMembersText = $shapeArabic('لا توجد بيانات لأفراد الأسرة مسجلة حاليًا.');

    $note1 = $shapeArabic('البطاقة وثيقة رسمية يجب المحافظة عليها');
    $note2 = $shapeArabic('عند الفقدان أو التلف يجب إبلاغ الأحوال المدنية');

    $formattedMembers = $membersCollection->values()->map(function ($member, $idx) use ($buildFullName, $shapeArabic, $translateRelation, $formatDate, $toDataUri, $defaultPhotoData) {
        $memberCitizen = $member->citizen ?? $member;
        $nameRaw = $buildFullName($memberCitizen) ?: ($member->name ?? '-');
        $relationRaw = $member->relationship ?? $member->relation ?? null;
        $relationArabic = $translateRelation($relationRaw);
        $birthDateFormatted = $formatDate(
            $memberCitizen?->date_of_birth
                ?? $memberCitizen?->birth_date
                ?? $member->date_of_birth
                ?? null
        ) ?? '-';
        $genderRaw = $memberCitizen?->gender ?? $member->gender ?? null;
        $genderFormatted = match ($genderRaw) {
            'male', 'M', 'ذكر' => $shapeArabic('ذكر'),
            'female', 'F', 'أنثى' => $shapeArabic('أنثى'),
            default => filled($genderRaw) ? $shapeArabic($genderRaw) : '-',
        };

        $memberPhotoField = $memberCitizen?->photo ?? $member->photo ?? null;
        $memberPhotoPath = $memberPhotoField
            ? storage_path('app/public/' . $memberPhotoField)
            : null;
        $memberPhotoData = $toDataUri($memberPhotoPath) ?? $defaultPhotoData;

        return [
            'index' => $idx + 1,
            'photo' => $memberPhotoData,
            'name' => $shapeArabic($nameRaw),
            'relation' => $shapeArabic($relationArabic),
            'gender' => $genderFormatted,
            'birth_date' => $birthDateFormatted,
        ];
    });
@endphp

<div class="page-center-wrapper">
    <div class="page-center-cell">
        <div class="sheet">

            @if ($frontLogoData)
                <img src="{{ $frontLogoData }}" class="sheet-watermark" alt="">
            @endif

            <div class="sheet-content">

                <table class="top-banner">
                    <tr>
                        <td class="banner-logo-cell">
                            @if ($frontLogoData)
                                <img src="{{ $frontLogoData }}" class="banner-logo" alt="Logo">
                            @endif
                        </td>

                        <td class="banner-title-cell">
                            <div class="doc-main-title">{{ $docTitle }}</div>
                            <div class="doc-sub-badge">{{ $docBadge }}</div>
                        </td>

                        <td class="banner-gov-cell">
                            <div class="gov-line-1">{{ $repText }}</div>
                            <div class="gov-line-2">{{ $minText }}</div>
                            <div class="gov-line-3">{{ $authText }}</div>
                        </td>
                    </tr>
                </table>

                <table class="meta-strip">
                    <tr>
                        <td class="meta-divider" style="width: 34%;">
                            <div class="meta-box-title">{{ $cardNumberLabel }}</div>
                            <div class="meta-box-value">{{ $cardNumber ?: '-' }}</div>
                        </td>
                        <td class="meta-divider" style="width: 33%;">
                            <div class="meta-box-title">{{ $statusLabel }}</div>
                            <div class="meta-box-value">{{ $statusText }}</div>
                        </td>
                        <td style="width: 33%;">
                            <div class="meta-box-title">{{ $membersCountLabel }}</div>
                            <div class="meta-box-value">{{ $membersCount ?? '-' }}</div>
                        </td>
                    </tr>
                </table>

                <table class="head-section">
                    <tr>
                        <td class="head-photo-td">
                            @if ($photoData)
                                <img src="{{ $photoData }}" class="photo-box" alt="Photo">
                            @else
                                <div class="photo-placeholder">{{ $photoPlaceholder }}</div>
                            @endif
                            <div class="photo-caption">{{ $photoCaption }}</div>
                        </td>

                        <td class="head-details-td">
                            <div class="section-header-bar">{{ $headSectionTitle }}</div>

                            <table class="info-grid">
                                <tr>
                                    <td class="info-val">{{ $headFullName ?: '-' }}</td>
                                    <td class="info-lbl">{{ $headNameLabel }}</td>
                                </tr>
                                <tr>
                                    <td class="info-val">{{ $familyName }}</td>
                                    <td class="info-lbl">{{ $familyNameLabel }}</td>
                                </tr>
                                <tr>
                                    <td class="info-val">{{ $address }}</td>
                                    <td class="info-lbl">{{ $addressLabel }}</td>
                                </tr>
                                @if (filled($headPhone))
                                    <tr>
                                        <td class="info-val">{{ $headPhone }}</td>
                                        <td class="info-lbl">{{ $phoneLabel }}</td>
                                    </tr>
                                @endif
                            </table>
                        </td>
                    </tr>
                </table>

                <table class="dates-section">
                    <tr>
                        <td style="width: 40%;">
                            <div class="date-box-lbl">{{ $issuePlaceLabel }}</div>
                            <div class="date-box-val">{{ $issuePlace }}</div>
                        </td>
                        <td style="width: 30%;">
                            <div class="date-box-lbl">{{ $expiryDateLabel }}</div>
                            <div class="date-box-val">{{ $expiryDate }}</div>
                        </td>
                        <td style="width: 30%;">
                            <div class="date-box-lbl">{{ $issueDateLabel }}</div>
                            <div class="date-box-val">{{ $issueDate }}</div>
                        </td>
                    </tr>
                </table>

                <div class="members-section">
                    <div class="section-header-bar">{{ $membersSectionTitle }}</div>

                    @if ($formattedMembers->isNotEmpty())
                        <table class="members-table">
                            <thead>
                            <tr>
                                <th class="col-center" style="width: 17%;">{{ $colBirthDateLabel }}</th>
                                <th class="col-center" style="width: 11%;">{{ $colGenderLabel }}</th>
                                <th class="col-center" style="width: 18%;">{{ $colRelationLabel }}</th>
                                <th style="width: 38%;">{{ $colNameLabel }}</th>
                                <th class="col-center" style="width: 10%;">{{ $colPhotoLabel }}</th>
                                <th class="col-center" style="width: 6%;">{{ $colIndexLabel }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($formattedMembers as $memberItem)
                                <tr>
                                    <td class="col-center">{{ $memberItem['birth_date'] }}</td>
                                    <td class="col-center">{{ $memberItem['gender'] }}</td>
                                    <td class="col-center">{{ $memberItem['relation'] }}</td>
                                    <td>{{ $memberItem['name'] }}</td>
                                    <td class="col-center">
                                        @if ($memberItem['photo'])
                                            <img src="{{ $memberItem['photo'] }}" class="member-photo" alt="Photo">
                                        @else
                                            <div class="member-photo-empty">-</div>
                                        @endif
                                    </td>
                                    <td class="col-center">{{ $memberItem['index'] }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-members">{{ $emptyMembersText }}</div>
                    @endif
                </div>

                <div class="notes-box">
                    <table class="notes-table">
                        <tr>
                            <td>{{ $note1 }}</td>
                        </tr>
                        <tr>
                            <td>{{ $note2 }}</td>
                        </tr>
                    </table>
                </div>

                <table class="doc-footer">
                    <tr>
                        <td class="footer-left">{{ $controlNumber }}</td>
                        <td class="footer-right">{{ $cardNumber ?: ($barcodeReference ?: '-') }}</td>
                    </tr>
                </table>

            </div>

        </div>
    </div>
</div>

</body>
</html>
