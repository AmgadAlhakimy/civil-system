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
            border: 2.5px solid #1e293b;
            border-radius: 3mm;
            background: #ffffff;
            padding: 2mm;
            text-align: right;
            page-break-inside: avoid;
        }

        .certificate-inner {
            width: 188mm;
            margin: 0 auto;
            border: 1px solid #b45309;
            border-radius: 2mm;
            background: #f8fafc;
            padding: 3.8mm 4mm;
        }

        .top-header {
            width: 100%;
            background: #1e293b;
            color: #ffffff;
            border-radius: 2mm;
            border-bottom: 3px solid #b45309;
            margin-bottom: 3mm;
            table-layout: fixed;
        }

        .top-header td {
            padding: 2.6mm 3mm;
            vertical-align: middle;
        }

        .hdr-left {
            width: 34%;
            text-align: right;
            border-right: 1px solid #475569;
        }

        .hdr-ref-block {
            direction: ltr;
            text-align: right;
        }

        .hdr-ref-lbl {
            font-size: 7.2px;
            color: #cbd5e1;
            font-weight: bold;
            direction: ltr;
            text-align: right;
        }

        .hdr-ref-val {
            font-size: 8.3px;
            color: #ffffff;
            font-weight: bold;
            margin-top: 0.4mm;
            direction: ltr;
            text-align: right;
            word-break: break-all;
        }

        .hdr-center {
            width: 32%;
            text-align: center;
        }

        .doc-title {
            font-size: 16.5px;
            font-weight: bold;
            color: #ffffff;
            line-height: 1.25;
        }

        .hdr-right {
            width: 34%;
            text-align: right;
            border-left: 1px solid #475569;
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
            color: #e2e8f0;
            line-height: 1.25;
        }

        .gov-3 {
            font-size: 7.5px;
            font-weight: bold;
            color: #cbd5e1;
            line-height: 1.25;
        }

        .deceased-hero {
            width: 100%;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-top: 3px solid #1e293b;
            border-radius: 2mm;
            margin-bottom: 3mm;
            table-layout: fixed;
        }

        .deceased-name-bar {
            background: #f1f5f9;
            padding: 2.3mm 3mm;
            text-align: center;
            border-bottom: 1px solid #cbd5e1;
        }

        .deceased-name-lbl {
            font-size: 7.6px;
            font-weight: bold;
            color: #475569;
        }

        .deceased-name-val {
            font-size: 13.5px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 0.6mm;
        }

        .deceased-grid {
            width: 100%;
            table-layout: fixed;
        }

        .deceased-grid td {
            padding: 1.4mm 2mm;
            font-size: 8.5px;
            line-height: 1.3;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            word-wrap: break-word;
        }

        .deceased-grid tr:last-child td {
            border-bottom: none;
        }

        .dg-val {
            width: 28%;
            font-weight: bold;
            color: #0f172a;
            text-align: right;
        }

        .dg-lbl {
            width: 22%;
            font-weight: bold;
            color: #1e293b;
            background: #f8fafc;
            text-align: right;
            white-space: nowrap;
        }

        .death-section {
            width: 100%;
            margin-bottom: 3mm;
        }

        .death-table {
            width: 100%;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            table-layout: fixed;
        }

        .death-table th.sec-bar {
            background: #1e293b;
            color: #ffffff;
            font-size: 8.6px;
            font-weight: bold;
            padding: 1.1mm 2.6mm;
            border: 1px solid #1e293b;
            border-right: 4px solid #b45309;
            text-align: right;
        }

        .death-table td.dt-val {
            width: 30%;
            font-size: 8.4px;
            font-weight: bold;
            color: #0f172a;
            padding: 1.4mm 2mm;
            border: 1px solid #cbd5e1;
            text-align: right;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .death-table td.dt-lbl {
            width: 20%;
            font-size: 8px;
            font-weight: bold;
            color: #1e293b;
            background: #f8fafc;
            padding: 1.4mm 2mm;
            border: 1px solid #cbd5e1;
            text-align: right;
            vertical-align: middle;
            white-space: nowrap;
        }

        .death-table tr:nth-child(even) td.dt-val {
            background: #f8fafc;
        }

        .notes-card {
            width: 100%;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-right: 4px solid #b45309;
            border-radius: 1.5mm;
            padding: 1.6mm 2.5mm;
            margin-bottom: 3mm;
            table-layout: fixed;
        }

        .notes-card td {
            text-align: right;
            font-size: 7.7px;
            font-weight: bold;
            color: #334155;
            line-height: 1.4;
            padding: 0.3mm 0;
            word-wrap: break-word;
        }

        .sign-card {
            width: 100%;
            margin-bottom: 2.5mm;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 2mm;
            table-layout: fixed;
        }

        .sign-card td {
            width: 33.33%;
            padding: 2mm 2.5mm;
            text-align: center;
            vertical-align: bottom;
            border-right: 1px solid #e2e8f0;
        }

        .sign-card td:first-child {
            border-right: none;
        }

        .sign-lbl {
            font-size: 7.6px;
            font-weight: bold;
            color: #64748b;
            margin-bottom: 6mm;
        }

        .sign-val {
            border-top: 1px solid #1e293b;
            padding-top: 1mm;
            font-size: 8.2px;
            font-weight: bold;
            color: #0f172a;
        }

        .official-seal {
            width: 18mm;
            height: 18mm;
            margin: 0 auto;
            border: 1.5px dashed #b45309;
            border-radius: 50%;
            line-height: 18mm;
            text-align: center;
            font-size: 7.2px;
            font-weight: bold;
            color: #92400e;
            background: #fffbeb;
        }

        .bottom-bar {
            width: 100%;
            border-top: 1.5px solid #1e293b;
            padding-top: 1.2mm;
            table-layout: fixed;
        }

        .bottom-bar td {
            font-size: 7.5px;
            font-weight: bold;
            color: #475569;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .b-left {
            text-align: left;
        }

        .b-center {
            text-align: center;
            color: #1e293b;
        }

        .b-right {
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

    $certModel = $certificate ?? $deathCertificate ?? null;

    $certModel?->loadMissing([
        'deceased',
        'issuedBy',
        'approvedBy',
    ]);

    $deceased = $certModel?->deceased;
    $issuer = $certModel?->issuedBy;
    $approver = $certModel?->approvedBy;

    $deceasedFullName = $shapeArabic($buildFullName($deceased));

    $genderRaw = strtolower((string) ($deceased?->gender ?? ''));
    $deceasedGender = match ($genderRaw) {
        'male', 'm', 'ذكر' => $shapeArabic('ذكر'),
        'female', 'f', 'أنثى' => $shapeArabic('أنثى'),
        default => filled($genderRaw) ? $shapeArabic($genderRaw) : '-',
    };

    $nationalIdRaw = $deceased?->national_id ?? null;
    $nationalId = filled($nationalIdRaw) ? (string) $nationalIdRaw : '-';

    $birthDate = $formatDate($deceased?->date_of_birth ?? $deceased?->birth_date ?? null) ?? '-';
    $deathDate = $formatDate($certModel?->death_date) ?? '-';
    $deathPlace = filled($certModel?->place_of_death) ? $shapeArabic($certModel->place_of_death) : '-';
    $deathCause = filled($certModel?->cause_of_death) ? $shapeArabic($certModel->cause_of_death) : '-';

    $issueDate = $formatDate($certModel?->issue_date) ?? '-';
    $approvedAt = $formatDate($certModel?->approved_at) ?? '-';
    $issuePlace = $shapeArabic('مصلحة الأحوال المدنية والسجل المدني');

    $witness1Attached = filled($certModel?->witness_1_front) || filled($certModel?->witness_1_back);
    $witness2Attached = filled($certModel?->witness_2_front) || filled($certModel?->witness_2_back);
    $witnessesStatus = match (true) {
        $witness1Attached && $witness2Attached => $shapeArabic('الشاهد الأول والثاني مرفقان'),
        $witness1Attached => $shapeArabic('الشاهد الأول مرفق'),
        $witness2Attached => $shapeArabic('الشاهد الثاني مرفق'),
        default => '-',
    };

    $controlNumber = '645120';
    $certReference = $certModel?->certificate_number ?: ($certModel?->id ?: '-');

    $repText = $shapeArabic('الجمهورية اليمنية');
    $minText = $shapeArabic('وزارة الداخلية');
    $authText = $shapeArabic('مصلحة الأحوال المدنية والسجل المدني');
    $docTitle = $shapeArabic('شهادة وفاة');

    $certNoLabel = $shapeArabic('رقم قيد الشهادة');
    $controlLabel = $shapeArabic('الرقم الرقابي');

    $deceasedNameLabel = $shapeArabic('اسم المتوفى الكامل');
    $genderLabel = $shapeArabic('الجنس');
    $nationalIdLabel = $shapeArabic('الرقم الوطني');
    $birthDateLabel = $shapeArabic('تاريخ الميلاد');
    $deathDateLabel = $shapeArabic('تاريخ الوفاة');
    $deathPlaceLabel = $shapeArabic('مكان الوفاة');
    $issuePlaceLabel = $shapeArabic('جهة الإصدار');

    $detailsSectionTitle = $shapeArabic('تفاصيل واقعة الوفاة والقيد');
    $deathCauseLabel = $shapeArabic('سبب الوفاة');
    $witnessesLabel = $shapeArabic('وثائق الشهود');
    $issueDateLabel = $shapeArabic('تاريخ الإصدار');
    $approvedAtLabel = $shapeArabic('تاريخ الاعتماد');

    $issuerName = filled($issuer?->name) ? $shapeArabic($issuer->name) : '-';
    $approverName = filled($approver?->name) ? $shapeArabic($approver->name) : '-';

    $signIssuerTitle = $shapeArabic('محرر الشهادة');
    $signSealTitle = $shapeArabic('الختم الرسمي');
    $signApproverTitle = $shapeArabic('المدير المعتمد');
    $sealText = $shapeArabic('ختم المصلحة');

    $note1 = $shapeArabic('شهادة الوفاة وثيقة رسمية مستخرجة إلكترونياً من نظام السجل المدني يجب المحافظة عليها');
    $note2 = $shapeArabic('أي كشط أو تعديل في بيانات هذه الوثيقة يلغي صحتها');
@endphp

<div class="page-center-wrapper">
    <div class="page-center-cell">
        <div class="certificate-outer">
            <div class="certificate-inner">

                <table class="top-header">
                    <tr>
                        <td class="hdr-left">
                            <div class="hdr-ref-block">
                                <div class="hdr-ref-lbl">{{ $certNoLabel }}</div>
                                <div class="hdr-ref-val">{{ $certReference }}</div>
                            </div>
                            <div class="hdr-ref-block" style="margin-top: 1.2mm;">
                                <div class="hdr-ref-lbl">{{ $controlLabel }}</div>
                                <div class="hdr-ref-val">{{ $controlNumber }}</div>
                            </div>
                        </td>

                        <td class="hdr-center">
                            <div class="doc-title">{{ $docTitle }}</div>
                        </td>

                        <td class="hdr-right">
                            <div class="gov-1">{{ $repText }}</div>
                            <div class="gov-2">{{ $minText }}</div>
                            <div class="gov-3">{{ $authText }}</div>
                        </td>
                    </tr>
                </table>

                <table class="deceased-hero">
                    <tr>
                        <td class="deceased-name-bar">
                            <div class="deceased-name-lbl">{{ $deceasedNameLabel }}</div>
                            <div class="deceased-name-val">{{ $deceasedFullName }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0;">
                            <table class="deceased-grid">
                                <tr>
                                    <td class="dg-val">{{ $nationalId }}</td>
                                    <td class="dg-lbl">{{ $nationalIdLabel }}</td>
                                    <td class="dg-val">{{ $deceasedGender }}</td>
                                    <td class="dg-lbl">{{ $genderLabel }}</td>
                                </tr>
                                <tr>
                                    <td class="dg-val">{{ $deathDate }}</td>
                                    <td class="dg-lbl">{{ $deathDateLabel }}</td>
                                    <td class="dg-val">{{ $birthDate }}</td>
                                    <td class="dg-lbl">{{ $birthDateLabel }}</td>
                                </tr>
                                <tr>
                                    <td class="dg-val">{{ $issuePlace }}</td>
                                    <td class="dg-lbl">{{ $issuePlaceLabel }}</td>
                                    <td class="dg-val">{{ $deathPlace }}</td>
                                    <td class="dg-lbl">{{ $deathPlaceLabel }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <div class="death-section">
                    <table class="death-table">
                        <thead>
                        <tr>
                            <th colspan="4" class="sec-bar">{{ $detailsSectionTitle }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="dt-val">{{ $deathCause }}</td>
                            <td class="dt-lbl">{{ $deathCauseLabel }}</td>
                            <td class="dt-val">{{ $witnessesStatus }}</td>
                            <td class="dt-lbl">{{ $witnessesLabel }}</td>
                        </tr>
                        <tr>
                            <td class="dt-val">{{ $approvedAt }}</td>
                            <td class="dt-lbl">{{ $approvedAtLabel }}</td>
                            <td class="dt-val">{{ $issueDate }}</td>
                            <td class="dt-lbl">{{ $issueDateLabel }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <table class="notes-card">
                    <tr>
                        <td>{{ $note1 }}</td>
                    </tr>
                    @if (filled($certModel?->notes))
                        <tr>
                            <td>{{ $shapeArabic('ملاحظات: ' . $certModel->notes) }}</td>
                        </tr>
                    @endif
                    @if (filled($certModel?->rejection_reason))
                        <tr>
                            <td>{{ $shapeArabic('سبب الرفض: ' . $certModel->rejection_reason) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td>{{ $note2 }}</td>
                    </tr>
                </table>

                <table class="sign-card">
                    <tr>
                        <td>
                            <div class="sign-lbl">{{ $signApproverTitle }}</div>
                            <div class="sign-val">{{ $approverName }}</div>
                        </td>
                        <td>
                            <div class="sign-lbl" style="margin-bottom: 1.5mm;">{{ $signSealTitle }}</div>
                            <div class="official-seal">{{ $sealText }}</div>
                        </td>
                        <td>
                            <div class="sign-lbl">{{ $signIssuerTitle }}</div>
                            <div class="sign-val">{{ $issuerName }}</div>
                        </td>
                    </tr>
                </table>

                <table class="bottom-bar">
                    <tr>
                        <td class="b-left">{{ $controlNumber }}</td>
                        <td class="b-center">{{ $authText }}</td>
                        <td class="b-right">{{ $certReference }}</td>
                    </tr>
                </table>

            </div>
        </div>
    </div>
</div>

</body>

</html>
