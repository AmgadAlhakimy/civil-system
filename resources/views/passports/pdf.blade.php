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
            height: 100%;
            margin: 0;
            padding: 0;
            direction: ltr;
            font-family: 'CardArabic', sans-serif;
            color: #1e293b;
        }

        /* حاوية التوسيط العمودي والأفقي لصفحة A4 (297mm - 20mm هوامش = 277mm) */
        .page-wrapper {
            width: 100%;
            height: 277mm;
            display: table;
        }

        .page-cell {
            display: table-cell;
            width: 100%;
            height: 277mm;
            vertical-align: middle;
            text-align: center;
        }

        .passport-page {
            width: 186mm;
            margin: 0 auto;
            border: 1.5px solid #94a3b8;
            border-radius: 3mm;
            padding: 4mm 5mm;
            background: #eef3f7;
            position: relative;
            overflow: hidden;
            page-break-inside: avoid;
            text-align: left;
        }

        .passport-watermark {
            position: absolute;
            top: 22mm;
            left: 58mm;
            width: 70mm;
            height: auto;
            opacity: 0.08;
            z-index: 0;
        }

        .passport-content {
            position: relative;
            z-index: 2;
        }

        table {
            border-collapse: collapse;
            direction: ltr;
            font-family: 'CardArabic', sans-serif;
        }

        .top-header {
            width: 100%;
            margin-bottom: 2mm;
        }

        .top-left {
            width: 34%;
            vertical-align: top;
            text-align: left;
        }

        .top-center {
            width: 24%;
            vertical-align: top;
            text-align: center;
        }

        .top-right {
            width: 42%;
            vertical-align: top;
            text-align: right;
        }

        .en-country {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.4px;
            color: #1e293b;
            line-height: 1.2;
        }

        .en-doc-title {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.2;
        }

        .ar-country {
            font-size: 13.5px;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.2;
        }

        .ar-doc-title {
            font-size: 11px;
            font-weight: bold;
            color: #1e293b;
            line-height: 1.2;
        }

        .emblem-img {
            width: 22mm;
            height: 13mm;
            display: block;
            margin: 0 auto;
        }

        .meta-strip {
            width: 100%;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 1.5mm;
            margin-bottom: 2.5mm;
        }

        .meta-cell {
            vertical-align: top;
            padding: 0 1mm;
        }

        .lbl-pair {
            font-size: 7.5px;
            color: #475569;
            font-weight: bold;
            line-height: 1.15;
            white-space: nowrap;
        }

        .lbl-pair-right {
            text-align: right;
        }

        .lbl-en {
            display: inline-block;
            vertical-align: middle;
        }

        .lbl-ar {
            display: inline-block;
            vertical-align: middle;
            margin-left: 5px;
        }

        .meta-val-en {
            font-size: 10.5px;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.25;
            padding-top: 0.5mm;
        }

        .passport-no-val {
            font-size: 12px;
            font-weight: bold;
            color: #991b1b;
            letter-spacing: 0.8px;
            text-align: right;
            line-height: 1.25;
            padding-top: 0.5mm;
        }

        .main-body {
            width: 100%;
        }

        .photo-col {
            width: 31mm;
            vertical-align: top;
            text-align: center;
            padding-right: 3mm;
        }

        .photo-box {
            width: 28mm;
            height: 36mm;
            object-fit: cover;
            border: 1px solid #94a3b8;
            border-radius: 1.5mm;
            display: block;
            margin: 0 auto;
        }

        .photo-placeholder {
            width: 28mm;
            height: 36mm;
            border: 1px dashed #94a3b8;
            border-radius: 1.5mm;
            text-align: center;
            line-height: 36mm;
            color: #64748b;
            font-size: 8px;
            background: #e2e8f0;
            margin: 0 auto;
        }

        .fields-col {
            width: 145mm;
            vertical-align: top;
        }

        .fields-table {
            width: 100%;
        }

        .field-block td {
            padding: 0.7mm 1mm;
            vertical-align: middle;
            border-bottom: 1px dotted #cbd5e1;
        }

        .f-en-label {
            width: 24%;
            font-size: 7.2px;
            font-weight: bold;
            color: #475569;
            text-align: left;
        }

        .f-en-val {
            width: 34%;
            font-size: 9.5px;
            font-weight: bold;
            color: #0f172a;
            text-align: left;
            letter-spacing: 0.3px;
        }

        .f-ar-val {
            width: 26%;
            font-size: 10px;
            font-weight: bold;
            color: #0f172a;
            text-align: right;
        }

        .f-ar-label {
            width: 16%;
            font-size: 7.5px;
            font-weight: bold;
            color: #475569;
            text-align: right;
            white-space: nowrap;
        }

        .split-en-left {
            width: 29%;
            text-align: left;
        }

        .split-en-right {
            width: 29%;
            text-align: left;
        }

        .split-ar-left {
            width: 21%;
            text-align: right;
        }

        .split-ar-right {
            width: 21%;
            text-align: right;
        }

        .mini-lbl-en {
            font-size: 6.8px;
            color: #475569;
            font-weight: bold;
            display: block;
            line-height: 1.1;
        }

        .mini-val-en {
            font-size: 9.2px;
            color: #0f172a;
            font-weight: bold;
            display: block;
            line-height: 1.2;
        }

        .mini-lbl-ar {
            font-size: 7px;
            color: #475569;
            font-weight: bold;
            display: block;
            line-height: 1.1;
        }

        .mini-val-ar {
            font-size: 9.5px;
            color: #0f172a;
            font-weight: bold;
            display: block;
            line-height: 1.2;
        }

        .mrz-box {
            margin-top: 3.5mm;
            padding: 2mm 2.5mm;
            border-top: 1.5px solid #64748b;
            background: rgba(255, 255, 255, 0.55);
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 10.5px;
            font-weight: bold;
            letter-spacing: 1.2px;
            color: #0f172a;
            line-height: 1.45;
            text-align: left;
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
        if ($text === null || $text === '') {
            return '-';
        }

        $text = (string) $text;

        if (! preg_match('/[\x{0600}-\x{06FF}]/u', $text)) {
            return $text;
        }

        return $arabic->utf8Glyphs($text);
    };

    $formatDate = function (mixed $date): string {
        if ($date instanceof \DateTimeInterface) {
            return $date->format('Y/m/d');
        }

        if (filled($date)) {
            return (string) $date;
        }

        return '-';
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

    $citizen = $passport->citizen;

    $givenNameAr = collect([
        $citizen?->first_name,
        $citizen?->father_name,
        $citizen?->middle_name,
    ])
        ->filter(fn ($v) => filled($v))
        ->join(' ');

    $surnameAr = filled($citizen?->last_name)
        ? $citizen->last_name
        : ($citizen?->surname ?? '');

    if (! filled($givenNameAr) && filled($citizen?->full_name)) {
        $givenNameAr = $citizen->full_name;
    }

    $givenNameEn = strtoupper(trim(collect([
        $citizen?->first_name_en,
        $citizen?->father_name_en,
        $citizen?->middle_name_en,
    ])->filter(fn ($v) => filled($v))->join(' '))) ?: '-';

    $surnameEn = strtoupper(trim((string) ($citizen?->last_name_en ?? $citizen?->surname_en ?? ''))) ?: '-';

    $typeCode = match ($passport->type) {
        'diplomatic' => 'D',
        'official' => 'O',
        default => 'P',
    };

    $genderRaw = strtolower((string) ($citizen?->gender ?? $citizen?->sex ?? ''));
    $sexCode = in_array($genderRaw, ['f', 'female', 'أنثى', 'انثى'], true) ? 'F' : 'M';
    $sexAr = $sexCode === 'F' ? 'أنثى' : 'ذكر';

    $occupationAr = $citizen?->occupation_ar ?? $citizen?->occupation ?? '-';
    $occupationEn = strtoupper((string) ($citizen?->occupation_en ?: '-'));

    $birthPlaceAr = $citizen?->birth_place_ar ?? $citizen?->place_of_birth ?? $citizen?->birth_place ?? '-';
    $birthPlaceEn = strtoupper((string) ($citizen?->birth_place_en ?: '-'));

    $authorityAr = $authorityAr
        ?? ($passport->issuing_authority_ar ?: ($passport->branch?->name ?? 'مصلحة الهجرة والجوازات'));

    $authorityEn = $authorityEn
        ?? strtoupper((string) ($passport->issuing_authority_en ?: '-'));

    $issueDateStr = $formatDate($passport->issue_date);
    $expiryDateStr = $formatDate($passport->expiry_date);
    $birthDateStr = $formatDate($citizen?->date_of_birth ?? $citizen?->birth_date);

    $photoPath = $citizen?->photo
        ? (is_file(storage_path('app/public/' . $citizen->photo))
            ? storage_path('app/public/' . $citizen->photo)
            : storage_path('app/private/' . $citizen->photo))
        : null;

    $photoData = $toDataUri($photoPath) ?? $toDataUri(public_path('images/default-citizen.png'));
    $logoData = $toDataUri(public_path('images/front-logo.png'));

    $passportNoClean = preg_replace('/[^A-Z0-9]/', '', strtoupper((string) ($passport->passport_number ?? '')));
    $surnameMrz = preg_replace('/[^A-Z]/', '', strtoupper($surnameEn === '-' ? '' : $surnameEn));
    $givenMrz = str_replace(' ', '<', preg_replace('/[^A-Z ]/', '', strtoupper($givenNameEn === '-' ? '' : $givenNameEn)));

    $mrzLine1 = substr('P<YEM' . $surnameMrz . '<<' . $givenMrz . str_repeat('<', 44), 0, 44);

    $birthMrz = $passport->citizen?->date_of_birth
        ? $passport->citizen->date_of_birth->format('ymd')
        : '000000';
    $expiryMrz = $passport->expiry_date
        ? $passport->expiry_date->format('ymd')
        : '000000';

    $mrzLine2 = substr(
        str_pad($passportNoClean, 9, '<') . '<YEM' . $birthMrz . '<' . $sexCode . $expiryMrz . str_repeat('<', 22),
        0,
        44
    );
@endphp

<div class="page-wrapper">
    <div class="page-cell">
        <div class="passport-page">

            @if ($logoData)
                <img src="{{ $logoData }}" class="passport-watermark" alt="">
            @endif

            <div class="passport-content">

                <table class="top-header">
                    <tr>
                        <td class="top-left">
                            <div class="en-country">REPUBLIC OF YEMEN</div>
                            <div class="en-doc-title">PASSPORT</div>
                        </td>
                        <td class="top-center">
                            @if ($logoData)
                                <img src="{{ $logoData }}" class="emblem-img" alt="Emblem">
                            @endif
                        </td>
                        <td class="top-right">
                            <div class="ar-country">{{ $shapeArabic('الجمهورية اليمنية') }}</div>
                            <div class="ar-doc-title">{{ $shapeArabic('جواز سفر') }}</div>
                        </td>
                    </tr>
                </table>

                <table class="meta-strip">
                    <tr>
                        <td class="meta-cell" style="width: 18%;">
                            <div class="lbl-pair">
                                <span class="lbl-en">TYPE</span>
                                <span class="lbl-ar">{{ $shapeArabic('النوع') }}</span>
                            </div>
                            <div class="meta-val-en">{{ $typeCode }}</div>
                        </td>

                        <td class="meta-cell" style="width: 34%;">
                            <div class="lbl-pair">
                                <span class="lbl-en">COUNTRY CODE</span>
                                <span class="lbl-ar">{{ $shapeArabic('رمز البلد') }}</span>
                            </div>
                            <div class="meta-val-en">YEM</div>
                        </td>

                        <td class="meta-cell" style="width: 48%;">
                            <div class="lbl-pair lbl-pair-right">
                                <span class="lbl-en">PASSPORT NO.</span>
                                <span class="lbl-ar">{{ $shapeArabic('رقم جواز السفر') }}</span>
                            </div>
                            <div class="passport-no-val">{{ $passport->passport_number ?: '-' }}</div>
                        </td>
                    </tr>
                </table>

                <table class="main-body">
                    <tr>
                        <td class="photo-col">
                            @if ($photoData)
                                <img src="{{ $photoData }}" class="photo-box" alt="Passport Photo">
                            @else
                                <div class="photo-placeholder">{{ $shapeArabic('صورة') }}</div>
                            @endif
                        </td>

                        <td class="fields-col">
                            <table class="fields-table">
                                <tr class="field-block">
                                    <td class="f-en-label">SURNAME</td>
                                    <td class="f-en-val">{{ $surnameEn }}</td>
                                    <td class="f-ar-val">{{ $shapeArabic($surnameAr ?: '-') }}</td>
                                    <td class="f-ar-label">{{ $shapeArabic('اللقب') }}</td>
                                </tr>

                                <tr class="field-block">
                                    <td class="f-en-label">GIVEN NAMES</td>
                                    <td class="f-en-val">{{ $givenNameEn }}</td>
                                    <td class="f-ar-val">{{ $shapeArabic($givenNameAr ?: '-') }}</td>
                                    <td class="f-ar-label">{{ $shapeArabic('الاسم') }}</td>
                                </tr>

                                <tr class="field-block">
                                    <td class="f-en-label">PROFESSION</td>
                                    <td class="f-en-val">{{ $occupationEn }}</td>
                                    <td class="f-ar-val">{{ $shapeArabic($occupationAr) }}</td>
                                    <td class="f-ar-label">{{ $shapeArabic('المهنة') }}</td>
                                </tr>

                                <tr class="field-block">
                                    <td class="f-en-label">PLACE OF BIRTH</td>
                                    <td class="f-en-val">{{ $birthPlaceEn }}</td>
                                    <td class="f-ar-val">{{ $shapeArabic($birthPlaceAr) }}</td>
                                    <td class="f-ar-label">{{ $shapeArabic('محل الميلاد') }}</td>
                                </tr>

                                <tr class="field-block">
                                    <td class="split-en-left">
                                        <span class="mini-lbl-en">DATE OF BIRTH</span>
                                        <span class="mini-val-en">{{ $birthDateStr }}</span>
                                    </td>
                                    <td class="split-en-right">
                                        <span class="mini-lbl-en">SEX</span>
                                        <span class="mini-val-en">{{ $sexCode }}</span>
                                    </td>
                                    <td class="split-ar-left">
                                        <span class="mini-lbl-ar">{{ $shapeArabic('الجنس') }}</span>
                                        <span class="mini-val-ar">{{ $shapeArabic($sexAr) }}</span>
                                    </td>
                                    <td class="split-ar-right">
                                        <span class="mini-lbl-ar">{{ $shapeArabic('تاريخ الميلاد') }}</span>
                                        <span class="mini-val-ar">{{ $birthDateStr }}</span>
                                    </td>
                                </tr>

                                <tr class="field-block">
                                    <td class="split-en-left">
                                        <span class="mini-lbl-en">DATE OF ISSUE</span>
                                        <span class="mini-val-en">{{ $issueDateStr }}</span>
                                    </td>
                                    <td class="split-en-right">
                                        <span class="mini-lbl-en">DATE OF EXPIRY</span>
                                        <span class="mini-val-en">{{ $expiryDateStr }}</span>
                                    </td>
                                    <td class="split-ar-left">
                                        <span class="mini-lbl-ar">{{ $shapeArabic('تاريخ الانتهاء') }}</span>
                                        <span class="mini-val-ar">{{ $expiryDateStr }}</span>
                                    </td>
                                    <td class="split-ar-right">
                                        <span class="mini-lbl-ar">{{ $shapeArabic('تاريخ الإصدار') }}</span>
                                        <span class="mini-val-ar">{{ $issueDateStr }}</span>
                                    </td>
                                </tr>

                                <tr class="field-block">
                                    <td class="f-en-label">ISSUING AUTHORITY</td>
                                    <td class="f-en-val">{{ $authorityEn }}</td>
                                    <td class="f-ar-val">{{ $shapeArabic($authorityAr) }}</td>
                                    <td class="f-ar-label">{{ $shapeArabic('جهة الإصدار') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <div class="mrz-box">
                    <div>{{ $mrzLine1 }}</div>
                    <div>{{ $mrzLine2 }}</div>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>
