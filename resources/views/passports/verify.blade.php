<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التحقق من الجواز | السجل المدني</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            padding: 32px 16px;
            font-family: 'Cairo', Tahoma, Arial, sans-serif;
            background: radial-gradient(circle at top, #fef3c7 0%, #fffbeb 45%, #f8fafc 100%);
            color: #1e293b;
            direction: rtl;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 640px;
        }

        .header {
            text-align: center;
            margin-bottom: 24px;
        }

        .emblem {
            width: 60px;
            height: 60px;
            margin: 0 auto 14px;
            background: linear-gradient(135deg, #92400e, #b45309);
            color: #ffffff;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 20px rgba(146, 64, 14, 0.2);
        }

        .emblem svg {
            width: 30px;
            height: 30px;
        }

        .header h1 {
            color: #78350f;
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
        }

        .card {
            background: #ffffff;
            border: 1px solid #fde68a;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 40px -15px rgba(120, 53, 15, 0.12);
        }

        .card-top-bar {
            height: 6px;
            background: linear-gradient(90deg, #b45309, #f59e0b, #b45309);
        }

        .card-body {
            padding: 28px;
        }

        .status-box {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 20px;
            margin-bottom: 26px;
            border-radius: 14px;
            font-size: 18px;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .status-box svg {
            width: 26px;
            height: 26px;
            flex-shrink: 0;
        }

        .status-box.valid {
            background: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .status-box.invalid {
            background: #fef2f2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .detail {
            padding: 15px 18px;
            background: #fffbeb;
            border: 1px solid #fef3c7;
            border-radius: 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(180, 83, 9, 0.06);
        }

        .detail.full-width {
            grid-column: 1 / -1;
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border-color: #fde68a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .detail.full-width .label {
            margin-bottom: 0;
            font-size: 14px;
            color: #92400e;
        }

        .detail.full-width .value {
            font-size: 20px;
            letter-spacing: 1px;
            color: #78350f;
            direction: ltr;
        }

        .label {
            display: block;
            margin-bottom: 6px;
            color: #78716c;
            font-size: 12.5px;
            font-weight: 600;
        }

        .value {
            display: block;
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            overflow-wrap: anywhere;
        }

        .verify-meta {
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px dashed #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: #64748b;
            flex-wrap: wrap;
            gap: 8px;
        }

        .footer {
            text-align: center;
            color: #64748b;
            font-size: 12.5px;
            margin-top: 22px;
            line-height: 1.8;
        }

        @media (max-width: 520px) {
            body {
                padding: 20px 12px;
                align-items: flex-start;
            }

            .card-body {
                padding: 20px 16px;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 22px;
            }

            .status-box {
                font-size: 16px;
                padding: 14px;
            }
        }
    </style>
</head>

<body>
<main class="container">
    <header class="header">
        <div class="emblem">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
        </div>
        <h1>السجل المدني</h1>
        <p>بوابة التحقق الإلكتروني من وثائق السفر</p>
    </header>

    <section class="card">
        <div class="card-top-bar"></div>
        <div class="card-body">
            <div class="status-box {{ $isValid ? 'valid' : 'invalid' }}">
                @if ($isValid)
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    <span>الجواز ساري المفعول وموثق</span>
                @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="15" y1="9" x2="9" y2="15"/>
                        <line x1="9" y1="9" x2="15" y2="15"/>
                    </svg>
                    <span>الجواز غير ساري المفعول</span>
                @endif
            </div>

            <div class="details">
                <div class="detail full-width">
                    <span class="label">رقم الجواز</span>
                    <span class="value">{{ $passport->passport_number }}</span>
                </div>

                @php
                    $citizen = $passport->citizen;
                    $fullName = $citizen
                        ? collect([
                            $citizen->first_name,
                            $citizen->father_name,
                            $citizen->middle_name,
                            $citizen->last_name,
                        ])->filter()->implode(' ')
                        : null;
                @endphp

                @if (filled($fullName))
                    <div class="detail full-width" style="background: #f8fafc; border-color: #e2e8f0;">
                        <span class="label" style="color: #64748b;">اسم حامل الجواز</span>
                        <span class="value" style="font-size: 16px; color: #0f172a; direction: rtl;">{{ $fullName }}</span>
                    </div>
                @endif

                <div class="detail">
                    <span class="label">نوع الجواز</span>
                    <span class="value">
                        {{ match ($passport->type) {
                            'ordinary' => 'عادي',
                            'diplomatic' => 'دبلوماسي',
                            'official' => 'رسمي',
                            default => 'غير محدد',
                        } }}
                    </span>
                </div>

                <div class="detail">
                    <span class="label">حالة الوثيقة</span>
                    <span class="value">
                        {{ match ($passport->status) {
                            'pending' => 'قيد الانتظار',
                            'rejected' => 'مرفوض',
                            'active' => 'ساري',
                            'expired' => 'منتهي',
                            'cancelled' => 'ملغي',
                            'lost' => 'مفقود',
                            'damaged' => 'تالف',
                            default => 'غير محدد',
                        } }}
                    </span>
                </div>

                <div class="detail">
                    <span class="label">تاريخ الإصدار</span>
                    <span class="value">
                        {{ $passport->issue_date?->format('d/m/Y') ?? 'غير محدد' }}
                    </span>
                </div>

                <div class="detail">
                    <span class="label">تاريخ الانتهاء</span>
                    <span class="value">
                        {{ $passport->expiry_date?->format('d/m/Y') ?? 'غير محدد' }}
                    </span>
                </div>
            </div>

            <div class="verify-meta">
                <span>تم التحقق عبر النظام الإلكتروني</span>
                <span>{{ now()->format('Y/m/d - h:i A') }}</span>
            </div>
        </div>
    </section>

    <footer class="footer">
        هذه الصفحة مخصصة للتحقق الإلكتروني الفوري من حالة الجواز.
        <br>
        لا تُعد هذه الصفحة بديلًا رسميًا عن وثيقة السفر الأصلية.
    </footer>
</main>
</body>
</html>
