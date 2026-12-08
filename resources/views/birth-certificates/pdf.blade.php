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
            margin: 8mm 6mm;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 280mm;
            margin: 0;
            padding: 0;
            direction: ltr;
            font-family: 'CardArabic', DejaVu Sans, sans-serif;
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
            height: 280mm;
            table-layout: fixed;
        }

        .page-center-cell {
            display: table-cell;
            width: 100%;
            height: 280mm;
            vertical-align: middle;
            text-align: center;
        }

        .certificate-outer {
            width: 194mm;
            margin: 0 auto;
            border: 2.5px solid #134e4a;
            border-radius: 3.5mm;
            background: #ffffff;
            padding: 2mm;
            text-align: right;
            page-break-inside: avoid;
        }

        .certificate-inner {
            width: 188mm;
            margin: 0 auto;
            border: 1px solid #99f6e4;
            border-radius: 2.5mm;
            background: #f8fafc;
            padding: 3.8mm 4mm;
        }

        .header-bar {
            width: 100%;
            background: #134e4a;
            color: #ffffff;
            border-radius: 2mm;
            margin-bottom: 3mm;
            table-layout: fixed;
        }

        .header-bar td {
            padding: 2.6mm 3mm;
            vertical-align: middle;
        }

        .hdr-left-cell {
            width: 34%;
            text-align: right;
            border-right: 1px solid #2dd4bf;
        }

        .hdr-ref-row {
            direction: ltr;
            text-align: right;
        }

        .hdr-ref-lbl {
            font-size: 7.2px;
            color: #99f6e4;
            font-weight: bold;
            direction: ltr;
            text-align: right;
        }

        .hdr-ref-val {
            font-size: 8.2px;
            color: #ffffff;
            font-weight: bold;
            margin-top: 0.4mm;
            direction: ltr;
            text-align: right;
            word-break: break-all;
        }

        .hdr-center-cell {
            width: 32%;
            text-align: center;
        }

        .doc-title {
            font-size: 16px;
            font-weight: bold;
            color: #ffffff;
            line-height: 1.25;
        }

        .hdr-right-cell {
            width: 34%;
            text-align: right;
            border-left: 1px solid #2dd4bf;
        }

        .gov-1 {
            font-size: 10px;
            font-weight: bold;
            color: #ffffff;
            line-height: 1.25;
        }

        .gov-2 {
            font-size: 8.5px;
            font-weight: bold;
            color: #ccfbf1;
            line-height: 1.25;
        }

        .gov-3 {
            font-size: 7.5px;
            font-weight: bold;
            color: #99f6e4;
            line-height: 1.25;
        }

        .accent-divider {
            width: 100%;
            height: 1mm;
            background: #b45309;
            margin-bottom: 3mm;
            border-radius: 0.5mm;
        }

        .hero-child-card {
            width: 100%;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-top: 3px solid #134e4a;
            border-radius: 2mm;
            margin-bottom: 3mm;
            table-layout: fixed;
        }

        .hero-name-banner {
            background: #f0fdfa;
            padding: 2.2mm 3mm;
            text-align: center;
            border-bottom: 1px dashed #99f6e4;
        }

        .hero-name-lbl {
            font-size: 7.6px;
            font-weight: bold;
            color: #0f766e;
        }

        .hero-name-val {
            font-size: 13.5px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 0.6mm;
        }

        .child-meta-grid {
            width: 100%;
            table-layout: fixed;
        }

        .child-meta-grid td {
            padding: 1.4mm 2mm;
            font-size: 8.5px;
            line-height: 1.3;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            word-wrap: break-word;
        }

        .child-meta-grid tr:last-child td {
            border-bottom: none;
        }

        .cm-val {
            width: 28%;
            font-weight: bold;
            color: #0f172a;
            text-align: right;
        }

        .cm-lbl {
            width: 22%;
            font-weight: bold;
            color: #134e4a;
            background: #f8fafc;
            text-align: right;
            white-space: nowrap;
        }

        .parents-wrap {
            width: 100%;
            margin-bottom: 3mm;
        }

        .parents-grid {
            width: 100%;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            table-layout: fixed;
        }

        .parents-grid th.section-title-th {
            background: #134e4a;
            color: #ffffff;
            font-size: 8.6px;
            font-weight: bold;
            padding: 1.1mm 2.6mm;
            border: 1px solid #134e4a;
            border-right: 4px solid #b45309;
            text-align: right;
        }

        .parents-grid th.sub-col-th {
            background: #f0fdfa;
            color: #134e4a;
            font-size: 7.8px;
            font-weight: bold;
            padding: 1.2mm 1.5mm;
            border: 1px solid #cbd5e1;
            border-bottom: 1.5px solid #b45309;
            text-align: center;
        }

        .parents-grid td {
            font-size: 8.2px;
            font-weight: bold;
            color: #1e293b;
            padding: 1.4mm 1.5mm;
            border: 1px solid #cbd5e1;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .parents-grid td.col-name {
            text-align: right;
            font-size: 8.8px;
            color: #0f172a;
        }

        .parents-grid tr:nth-child(even) td {
            background: #f8fafc;
        }

        .notes-panel {
            width: 100%;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-right: 4px solid #b45309;
            border-radius: 1.5mm;
            padding: 1.6mm 2.5mm;
            margin-bottom: 3mm;
            table-layout: fixed;
        }

        .notes-panel td {
            text-align: right;
            font-size: 7.7px;
            font-weight: bold;
            color: #334155;
            line-height: 1.4;
            padding: 0.3mm 0;
            word-wrap: break-word;
        }

        .signatures-grid {
            width: 100%;
            margin-bottom: 2.5mm;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 2mm;
            table-layout: fixed;
        }

        .signatures-grid td {
            width: 33.33%;
            padding: 2mm 2.5mm;
            text-align: center;
            vertical-align: bottom;
            border-right: 1px solid #e2e8f0;
        }

        .signatures-grid td:first-child {
            border-right: none;
        }

        .sig-role {
            font-size: 7.6px;
            font-weight: bold;
            color: #64748b;
            margin-bottom: 6mm;
        }

        .sig-name {
            border-top: 1px solid #134e4a;
            padding-top: 1mm;
            font-size: 8.2px;
            font-weight: bold;
            color: #0f172a;
        }

        .seal-circle {
            width: 18mm;
            height: 18mm;
            margin: 0 auto;
            border: 1.5px dashed #b45309;
            border-radius: 50%;
            line-height: 18mm;
            text-align: center;
            font-size: 7.2px;
            font-weight: bold;
            color: #b45309;
            background: #fffbeb;
        }

        .footer-bar {
            width: 100%;
            border-top: 1.5px solid #134e4a;
            padding-top: 1.2mm;
            table-layout: fixed;
        }

        .footer-bar td {
            font-size: 7.5px;
            font-weight: bold;
            color: #475569;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .f-left {
            text-align: left;
        }

        .f-center {
            text-align: center;
            color: #134e4a;
        }

        .f-right {
            text-align: right;
            word-break: break-all;
        }
    </style>
    <title></title>
</head>

<body>

@php
    use ArPHP\I18N\Arabic;

    $arabic = new Arabic();

    $shapeArabic = function (mixed $text) use ($arabic): string {
        if ($text === null || trim((string) $text) === '') {
            return '-';
        }

        $text = (string) $text;

        if (! preg_match('/[\x{0600}-\x{06FF}]/u', $text)) {
            return $text;
        }

        return $arabic->utf8Glyphs($text);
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

    $birthCertificate->loadMissing([
        'child',
        'father',
        'mother',
        'branch',
        'issuedBy',
        'approvedBy',
    ]);

    $child = $birthCertificate->child;
    $father = $birthCertificate->father;
    $mother = $birthCertificate->mother;
    $branch = $birthCertificate->branch;
    $issuer = $birthCertificate->issuedBy;
    $approver = $birthCertificate->approvedBy;

    $childFullName = $shapeArabic($buildFullName($child));
    $fatherFullName = $shapeArabic($buildFullName($father));
    $motherFullName = $shapeArabic($buildFullName($mother));

    $genderRaw = strtolower((string) ($child?->gender ?? ''));
    $childGender = match ($genderRaw) {
        'male', 'm', 'ذكر' => $shapeArabic('ذكر'),
        'female', 'f', 'أنثى' => $shapeArabic('أنثى'),
        default => filled($child?->gender) ? $shapeArabic($child->gender) : '-',
    };

    $birthDate = $formatDate($child?->date_of_birth ?? $child?->birth_date ?? null) ?? '-';
    $birthPlaceRaw = $child?->place_of_birth ?? $child?->birth_place ?? null;
    $birthPlace = filled($birthPlaceRaw) ? $shapeArabic($birthPlaceRaw) : '-';

    $issueDate = $formatDate($birthCertificate->issue_date) ?? '-';
    $approvedAt = $formatDate($birthCertificate->approved_at) ?? '-';

    $rawIssuePlace = $branch?->name ?? $branch?->title ?? null;
    $issuePlace = filled($rawIssuePlace)
        ? $shapeArabic($rawIssuePlace)
        : $shapeArabic('مصلحة الأحوال المدنية والسجل المدني');

    $controlNumber = '645120';
    $certReference = $birthCertificate->id ?: '-';

    $repText = $shapeArabic('الجمهورية اليمنية');
    $minText = $shapeArabic('وزارة الداخلية');
    $authText = $shapeArabic('مصلحة الأحوال المدنية والسجل المدني');
    $docTitle = $shapeArabic('شهادة ميلاد');

    $certNoLabel = $shapeArabic('رقم قيد الشهادة');
    $controlLabel = $shapeArabic('الرقم الرقابي');

    $childNameLabel = $shapeArabic('اسم المولود الكامل');
    $genderLabel = $shapeArabic('الجنس');
    $birthPlaceLabel = $shapeArabic('مكان الميلاد');
    $birthDateLabel = $shapeArabic('تاريخ الميلاد');
    $issuePlaceLabel = $shapeArabic('جهة الإصدار');
    $approvedAtLabel = $shapeArabic('تاريخ الاعتماد');
    $issueDateLabel = $shapeArabic('تاريخ الإصدار');

    $parentsSectionTitle = $shapeArabic('بيانات الوالدين المسجلين');
    $colIndexLabel = $shapeArabic('م');
    $colNameLabel = $shapeArabic('الاسم الكامل');
    $colRelationLabel = $shapeArabic('الصفة');

    $fatherRole = $shapeArabic('الأب');
    $motherRole = $shapeArabic('الأم');
    $issuerName = filled($issuer?->name) ? $shapeArabic($issuer->name) : '-';
    $approverName = filled($approver?->name) ? $shapeArabic($approver->name) : '-';

    $signIssuerTitle = $shapeArabic('محرر الشهادة');
    $signSealTitle = $shapeArabic('الختم الرسمي');
    $signApproverTitle = $shapeArabic('المدير المعتمد');
    $sealText = $shapeArabic('ختم المصلحة');

    $note1 = $shapeArabic('شهادة الميلاد وثيقة رسمية مستخرجة إلكترونياً من نظام السجل المدني يجب المحافظة عليها');
    $note2 = $shapeArabic('أي كشط أو تعديل في بيانات هذه الوثيقة يلغي صحتها');
@endphp

<div class="page-center-wrapper">
    <div class="page-center-cell">
        <div class="certificate-outer">
            <div class="certificate-inner">

                <table class="header-bar">
                    <tr>
                        <td class="hdr-left-cell">
                            <div class="hdr-ref-row">
                                <div class="hdr-ref-lbl">{{ $certNoLabel }}</div>
                                <div class="hdr-ref-val">{{ $certReference }}</div>
                            </div>
                            <div class="hdr-ref-row" style="margin-top: 1.2mm;">
                                <div class="hdr-ref-lbl">{{ $controlLabel }}</div>
                                <div class="hdr-ref-val">{{ $controlNumber }}</div>
                            </div>
                        </td>

                        <td class="hdr-center-cell">
                            <div class="doc-title">{{ $docTitle }}</div>
                        </td>

                        <td class="hdr-right-cell">
                            <div class="gov-1">{{ $repText }}</div>
                            <div class="gov-2">{{ $minText }}</div>
                            <div class="gov-3">{{ $authText }}</div>
                        </td>
                    </tr>
                </table>

                <div class="accent-divider"></div>

                <table class="hero-child-card">
                    <tr>
                        <td class="hero-name-banner">
                            <div class="hero-name-lbl">{{ $childNameLabel }}</div>
                            <div class="hero-name-val">{{ $childFullName }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0;">
                            <table class="child-meta-grid">
                                <tr>
                                    <td class="cm-val">{{ $birthDate }}</td>
                                    <td class="cm-lbl">{{ $birthDateLabel }}</td>
                                    <td class="cm-val">{{ $childGender }}</td>
                                    <td class="cm-lbl">{{ $genderLabel }}</td>
                                </tr>
                                <tr>
                                    <td class="cm-val">{{ $birthPlace }}</td>
                                    <td class="cm-lbl">{{ $birthPlaceLabel }}</td>
                                    <td class="cm-val">{{ $issuePlace }}</td>
                                    <td class="cm-lbl">{{ $issuePlaceLabel }}</td>
                                </tr>
                                <tr>
                                    <td class="cm-val">{{ $approvedAt }}</td>
                                    <td class="cm-lbl">{{ $approvedAtLabel }}</td>
                                    <td class="cm-val">{{ $issueDate }}</td>
                                    <td class="cm-lbl">{{ $issueDateLabel }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <div class="parents-wrap">
                    <table class="parents-grid">
                        <thead>
                        <tr>
                            <th colspan="3" class="section-title-th">{{ $parentsSectionTitle }}</th>
                        </tr>
                        <tr>
                            <th class="sub-col-th" style="width: 18%;">{{ $colRelationLabel }}</th>
                            <th class="sub-col-th" style="width: 74%;">{{ $colNameLabel }}</th>
                            <th class="sub-col-th" style="width: 8%;">{{ $colIndexLabel }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>{{ $fatherRole }}</td>
                            <td class="col-name">{{ $fatherFullName }}</td>
                            <td>1</td>
                        </tr>
                        <tr>
                            <td>{{ $motherRole }}</td>
                            <td class="col-name">{{ $motherFullName }}</td>
                            <td>2</td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <table class="notes-panel">
                    <tr>
                        <td>{{ $note1 }}</td>
                    </tr>
                    @if (filled($birthCertificate->notes))
                        <tr>
                            <td>{{ $shapeArabic('ملاحظات: ' . $birthCertificate->notes) }}</td>
                        </tr>
                    @endif
                    @if (filled($birthCertificate->rejection_reason))
                        <tr>
                            <td>{{ $shapeArabic('سبب الرفض: ' . $birthCertificate->rejection_reason) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td>{{ $note2 }}</td>
                    </tr>
                </table>

                <table class="signatures-grid">
                    <tr>
                        <td>
                            <div class="sig-role">{{ $signApproverTitle }}</div>
                            <div class="sig-name">{{ $approverName }}</div>
                        </td>
                        <td>
                            <div class="sig-role" style="margin-bottom: 1.5mm;">{{ $signSealTitle }}</div>
                            <div class="seal-circle">{{ $sealText }}</div>
                        </td>
                        <td>
                            <div class="sig-role">{{ $signIssuerTitle }}</div>
                            <div class="sig-name">{{ $issuerName }}</div>
                        </td>
                    </tr>
                </table>

                <table class="footer-bar">
                    <tr>
                        <td class="f-left">{{ $controlNumber }}</td>
                        <td class="f-center">{{ $authText }}</td>
                        <td class="f-right">{{ $certReference }}</td>
                    </tr>
                </table>

            </div>
        </div>
    </div>
</div>

</body>

</html>
