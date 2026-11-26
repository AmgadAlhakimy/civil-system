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
            margin: 8mm;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 281mm;
            margin: 0;
            padding: 0;
            direction: ltr;
            font-family: 'CardArabic', sans-serif;
            color: #1f2937;
            text-align: right;
        }

        table {
            direction: ltr;
            border-collapse: collapse;
        }

        .page-layout {
            width: 100%;
            height: 281mm;
            margin: 0 auto;
            table-layout: fixed;
            page-break-inside: avoid;
            page-break-after: avoid;
        }

        .page-half {
            height: 140.5mm;
            vertical-align: middle;
            text-align: center;
            page-break-inside: avoid;
        }

        .card {
            width: 106mm;
            height: auto;
            margin: 0 auto;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            border-radius: 3mm;
            background: #f2f5f7;
            position: relative;
            text-align: right;
            page-break-inside: avoid;
        }

        .front {
            padding: 2.5mm 3.5mm;
        }

        .card-watermark {
            position: absolute;
            top: 15mm;
            left: 36mm;
            width: 34mm;
            height: auto;
            opacity: 0.08;
            z-index: 0;
        }

        .front-content {
            position: relative;
            z-index: 2;
        }

        .front-photo-fixed {
            position: absolute;
            top: 2.5mm;
            left: 3.5mm;
            z-index: 3;
        }

        .photo-box {
            width: 19.5mm;
            height: 24mm;
            object-fit: cover;
            border-radius: 1mm;
            display: block;
        }

        .photo-placeholder {
            width: 19.5mm;
            height: 24mm;
            border: 1px dashed #94a3b8;
            border-radius: 1mm;
            text-align: center;
            line-height: 24mm;
            color: #64748b;
            font-size: 7.5px;
            background: #e2e8f0;
        }

        .front-header {
            width: 100%;
            height: 15mm;
        }

        .front-photo-spacer {
            width: 21%;
        }

        .front-logo-cell {
            width: 28%;
            text-align: center;
            vertical-align: top;
        }

        .front-heading-cell {
            width: 51%;
            text-align: center;
            vertical-align: top;
        }

        .gov-line-1 {
            font-size: 10.2px;
            font-weight: bold;
            line-height: 1.15;
            color: #1f2937;
        }

        .gov-line-2 {
            font-size: 9.8px;
            font-weight: bold;
            line-height: 1.15;
            color: #1f2937;
        }

        .gov-line-3 {
            font-size: 8px;
            font-weight: bold;
            line-height: 1.15;
            color: #1f2937;
            white-space: nowrap;
        }

        .front-logo {
            width: 26mm;
            height: 14mm;
        }

        .card-title {
            text-align: center;
            padding-left: 15mm;
            font-size: 13px;
            font-weight: bold;
            line-height: 1.1;
            color: #36506e;
            margin: 0.5mm 0 1mm;
        }

        .front-info {
            width: 100%;
        }

        .front-info td {
            padding: 0.4mm 0;
            line-height: 1.15;
            vertical-align: middle;
        }

        .info-value-cell {
            width: 68%;
            text-align: right;
            padding-right: 2.5mm;
        }

        .info-label-cell {
            width: 32%;
            text-align: right;
            font-size: 9.2px;
            font-weight: bold;
            color: #2c3e50;
            white-space: nowrap;
        }

        .national-number {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
            line-height: 1.05;
            color: #36506e;
            display: inline-block;
        }

        .full-name {
            text-align: center;
            font-size: 12.5px;
            font-weight: bold;
            line-height: 1.15;
            color: #111827;
            padding: 0.6mm 0 !important;
        }

        .birth-value {
            font-size: 9.5px;
            font-weight: bold;
            line-height: 1.15;
            color: #1f2937;
            vertical-align: middle;
        }

        .date-ltr {
            display: inline-block;
            vertical-align: middle;
            line-height: 1.15;
            position: relative;
            top: 0.35mm;
        }

        .front-footer-wrapper {
            position: relative;
            z-index: 2;
            margin-top: 1.8mm;
        }

        .front-footer {
            width: 100%;
        }

        .front-footer td {
            padding: 0;
            vertical-align: bottom;
            line-height: 1;
        }

        .serial-cell {
            width: 20%;
            text-align: left;
            vertical-align: middle !important;
            padding-left: 1.5mm !important;
            font-size: 10.5px;
            font-weight: bold;
            color: #2c3e50;
        }

        .front-barcode-cell {
            width: 56%;
            text-align: center;
        }

        .front-barcode-cell img {
            width: 53mm;
            height: 12.5mm;
            object-fit: fill;
            display: block;
            margin: 0 auto;
        }

        .blood-type-cell {
            width: 24%;
            text-align: center;
            vertical-align: middle !important;
        }

        .blood-label {
            font-size: 8.8px;
            font-weight: bold;
            line-height: 1.15;
            color: #2c3e50;
            margin-bottom: 0.5mm;
        }

        .blood-value {
            color: #b84050;
            font-size: 11.5px;
            font-weight: bold;
            line-height: 1;
            display: inline-block;
        }

        .back {
            padding: 2.5mm 3.5mm;
        }

        .back-top {
            width: 100%;
            height: 15.5mm;
        }

        .back-logo-cell {
            width: 32%;
            text-align: left;
            vertical-align: top;
        }

        .back-info-cell {
            width: 68%;
            vertical-align: top;
        }

        .back-logo {
            width: 28mm;
            height: 15mm;
            opacity: 0.65;
        }

        .dates-table {
            width: 100%;
        }

        .dates-table td {
            padding: 0.4mm 0;
            line-height: 1.15;
            vertical-align: middle;
        }

        .back-value {
            width: 64%;
            text-align: right;
            font-size: 9.5px;
            font-weight: bold;
            color: #0f172a;
            padding-right: 2.5mm;
        }

        .back-label {
            width: 36%;
            text-align: right;
            font-size: 9.2px;
            font-weight: bold;
            color: #475569;
            white-space: nowrap;
        }

        .instructions {
            width: 100%;
            margin-top: 1mm;
            padding: 0.5mm 0;
            border-top: 1px solid #dce4ee;
            border-bottom: 1px solid #dce4ee;
            text-align: center;
        }

        .instructions td {
            font-size: 8.5px;
            font-weight: bold;
            line-height: 1.2;
            padding: 0.25mm 0;
            color: #334155;
            text-align: center;
        }

        .barcode-area {
            width: 100%;
            text-align: center;
            margin-top: 1.5mm;
        }

        .pdf417-image {
            width: 96mm;
            height: 20mm;
            object-fit: fill;
            display: block;
            margin: 0 auto;
        }

        .barcode-placeholder {
            width: 96mm;
            height: 20mm;
            margin: 0 auto;
            border: 1px dashed #94a3b8;
            text-align: center;
            line-height: 20mm;
            color: #64748b;
            font-size: 8.5px;
        }

        .back-footer-wrapper {
            margin-top: 1.2mm;
        }

        .back-footer {
            width: 100%;
        }

        .back-footer td {
            width: 50%;
            padding: 0;
            vertical-align: bottom;
            line-height: 1;
        }

        .control-number {
            text-align: left;
            font-size: 11px;
            font-weight: bold;
            color: #1f2937;
        }

        .reference-number {
            text-align: right;
            font-size: 11px;
            font-weight: bold;
            color: #1f2937;
            letter-spacing: 0.5px;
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

    $citizen = $identityCard->citizen;

    $fullName = collect([
        $citizen?->first_name,
        $citizen?->father_name,
        $citizen?->middle_name,
        $citizen?->last_name,
    ])
        ->filter(fn ($value) => filled($value))
        ->join(' ');

    $fullName = $shapeArabic($fullName);

    $nationalId = $identityCard->national_id;

    $rawBirthPlace = $citizen?->place_of_birth
        ?? $citizen?->birth_place
        ?? $identityCard->place_of_birth
        ?? $identityCard->birth_place
        ?? null;

    $birthPlace = filled($rawBirthPlace) ? $shapeArabic($rawBirthPlace) : null;

    $birthDate = $formatDate(
        $citizen?->date_of_birth
            ?? $citizen?->birth_date
            ?? $identityCard->date_of_birth
            ?? $identityCard->birth_date
            ?? null
    );

    $bloodType = $citizen?->blood_type;

    $photoPath = $citizen?->photo
        ? storage_path('app/public/' . $citizen->photo)
        : null;

    $photoData = $toDataUri($photoPath)
        ?? $toDataUri(public_path('images/default-citizen.png'));

    $serialNumber = '7/A';

    $rawIssuePlace = $identityCard->branch?->name
        ?? $identityCard->branch?->title
        ?? null;

    $issuePlace = filled($rawIssuePlace)
        ? $shapeArabic($rawIssuePlace)
        : (filled($authority ?? null) ? $authority : '-');

    $issueDate = $formatDate($identityCard->issue_date);
    $expiryDate = $formatDate($identityCard->expiry_date);

    $barcodeReference = $identityCard->barcode_reference;
    $controlNumber = '645120';

    $frontLogoPath = public_path('images/front-logo.png');
    $backLogoPath = public_path('images/back-logo.png');

    $frontLogoData = $toDataUri($frontLogoPath);
    $backLogoData = $toDataUri($backLogoPath);

    $frontBarcodeData = filled($frontBarcode ?? null)
        ? 'data:image/png;base64,' . $frontBarcode
        : null;

    $pdf417Data = filled($pdf417Barcode ?? null)
        ? 'data:image/png;base64,' . $pdf417Barcode
        : null;

    $repText = $shapeArabic('الجمهورية اليمنية');
    $minText = $shapeArabic('وزارة الداخلية');
    $authText = $shapeArabic('مصلحة الأحوال المدنية والسجل المدني');
    $cardTitle = $shapeArabic('بطاقة شخصية');
    $nationalIdLabel = $shapeArabic('الرقم الوطني');
    $birthLabel = $shapeArabic('مكان وتاريخ الميلاد');
    $bloodLabel = $shapeArabic('فصيلة الدم');
    $photoPlaceholder = $shapeArabic('صورة');

    $issuePlaceLabel = $shapeArabic('جهة الإصدار');
    $issueDateLabel = $shapeArabic('تاريخ الإصدار');
    $expiryDateLabel = $shapeArabic('تاريخ الانتهاء');

    $instruction1 = $shapeArabic('البطاقة وثيقة هامة يجب الحفاظ عليها');
    $instruction2 = $shapeArabic('في حالة فقدان البطاقة يجب إبلاغ أقرب مركز شرطة');

    $barcodePlaceholder = $shapeArabic('لا يتوفر رمز البار كود');
@endphp

<table class="page-layout">

    <tr>
        <td class="page-half">
            <div class="card front">

                @if ($frontLogoData)
                    <img src="{{ $frontLogoData }}" class="card-watermark" alt="">
                @endif

                <div class="front-photo-fixed">
                    @if ($photoData)
                        <img src="{{ $photoData }}" class="photo-box" alt="Photo">
                    @else
                        <div class="photo-placeholder">
                            {{ $photoPlaceholder }}
                        </div>
                    @endif
                </div>

                <div class="front-content">
                    <table class="front-header">
                        <tr>
                            <td class="front-photo-spacer"></td>

                            <td class="front-logo-cell">
                                @if ($frontLogoData)
                                    <img src="{{ $frontLogoData }}" class="front-logo" alt="Logo">
                                @endif
                            </td>

                            <td class="front-heading-cell">
                                <div class="gov-line-1">{{ $repText }}</div>
                                <div class="gov-line-2">{{ $minText }}</div>
                                <div class="gov-line-3">{{ $authText }}</div>
                            </td>
                        </tr>
                    </table>

                    <div class="card-title">
                        {{ $cardTitle }}
                    </div>

                    <table class="front-info">
                        <tr>
                            <td class="info-value-cell">
                                <span class="national-number">{{ $nationalId ?: '-' }}</span>
                            </td>
                            <td class="info-label-cell">{{ $nationalIdLabel }}</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="full-name">
                                {{ $fullName }}
                            </td>
                        </tr>
                        <tr>
                            <td class="info-value-cell birth-value">
                                @if ($birthDate)
                                    <span class="date-ltr">{{ $birthDate }}</span>
                                @endif
                                @if ($birthPlace && $birthDate)
                                    -
                                @endif
                                @if ($birthPlace)
                                    {{ $birthPlace }}
                                @endif
                                @if (! $birthPlace && ! $birthDate)
                                    -
                                @endif
                            </td>
                            <td class="info-label-cell">{{ $birthLabel }}</td>
                        </tr>
                    </table>
                </div>

                <div class="front-footer-wrapper">
                    <table class="front-footer">
                        <tr>
                            <td class="serial-cell">
                                {{ $serialNumber ?: '-' }}
                            </td>

                            <td class="front-barcode-cell">
                                @if ($frontBarcodeData)
                                    <img src="{{ $frontBarcodeData }}" alt="Barcode">
                                @else
                                    {{ $nationalId ?: '-' }}
                                @endif
                            </td>

                            <td class="blood-type-cell">
                                <div class="blood-label">{{ $bloodLabel }}</div>
                                <div class="blood-value">{{ $bloodType ?: '-' }}</div>
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
        </td>
    </tr>

    <tr>
        <td class="page-half">
            <div class="card back">

                <table class="back-top">
                    <tr>
                        <td class="back-logo-cell">
                            @if ($backLogoData)
                                <img src="{{ $backLogoData }}" class="back-logo" alt="Logo">
                            @endif
                        </td>

                        <td class="back-info-cell">
                            <table class="dates-table">
                                <tr>
                                    <td class="back-value">{{ $issuePlace }}</td>
                                    <td class="back-label">{{ $issuePlaceLabel }}</td>
                                </tr>
                                <tr>
                                    <td class="back-value">{{ $issueDate ?: '-' }}</td>
                                    <td class="back-label">{{ $issueDateLabel }}</td>
                                </tr>
                                <tr>
                                    <td class="back-value">{{ $expiryDate ?: '-' }}</td>
                                    <td class="back-label">{{ $expiryDateLabel }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <table class="instructions">
                    <tr>
                        <td>{{ $instruction1 }} </td>
                    </tr>
                    <tr>
                        <td>{{ $instruction2 }} </td>
                    </tr>
                </table>

                <div class="barcode-area">
                    @if ($pdf417Data)
                        <img src="{{ $pdf417Data }}" class="pdf417-image" alt="PDF417 Barcode">
                    @else
                        <div class="barcode-placeholder">{{ $barcodePlaceholder }}</div>
                    @endif
                </div>

                <div class="back-footer-wrapper">
                    <table class="back-footer">
                        <tr>
                            <td class="control-number">
                                {{ $controlNumber ?: '-' }}
                            </td>
                            <td class="reference-number">
                                {{ $nationalId ?: ($barcodeReference ?: '-') }}
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
        </td>
    </tr>

</table>

</body>
</html>
