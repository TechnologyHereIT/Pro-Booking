<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عقد رقم {{ $contract->contract_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            padding: 40px;
            font-size: 14px;
            line-height: 1.8;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .contract-number {
            font-size: 16px;
            color: #333;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
            text-decoration: underline;
        }
        .row {
            display: flex;
            margin-bottom: 8px;
        }
        .label {
            width: 200px;
            font-weight: bold;
        }
        .terms {
            border: 1px solid #ccc;
            padding: 20px;
            white-space: pre-line;
            background: #f9f9f9;
        }
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 80px;
        }
        .signature-box {
            width: 40%;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 10px;
        }
        @media print {
            body {
                padding: 20px;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <div class="title">عقد اتفاقية تعاون</div>
        <div class="contract-number">رقم العقد: {{ $contract->contract_number }}</div>
    </div>

    <div class="section">
        <div class="section-title">بيانات الطرف الاول:</div>
        <div class="row">
            <div class="label">الاسم:</div>
            <div>بوابة التقنية هنا</div>
        </div>
        <div class="row">
            <div class="label">السجل التجاري:</div>
            <div>20201112536</div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">بيانات الطرف الثاني:</div>
        <div class="row">
            <div class="label">الاسم:</div>
            <div>{{ $contract->party->name }}</div>
        </div>
        <div class="row">
            <div class="label">نوع الطرف:</div>
            <div>{{ $contract->party_type == 'App\Models\User' && $contract->party->isStaff() ? 'موظف / عامل' : 'شركة / مؤسسة' }}</div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">شروط وبيانات العقد:</div>
        <div class="row">
            <div class="label">قيمة العقد:</div>
            <div>{{ $contract->total_amount }} ريال سعودي</div>
        </div>
        <div class="row">
            <div class="label">تاريخ البداية:</div>
            <div>{{ $contract->start_date->format('d/m/Y') }}</div>
        </div>
        <div class="row">
            <div class="label">تاريخ الانتهاء:</div>
            <div>{{ $contract->end_date->format('d/m/Y') }}</div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">بنود الاتفاق:</div>
        <div class="terms">{{ $contract->terms }}</div>
    </div>

    <div class="signatures">
        <div class="signature-box">
            <div>الطرف الاول</div>
            <div>بوابة التقنية</div>
        </div>
        <div class="signature-box">
            <div>الطرف الثاني</div>
            <div>{{ $contract->party->name }}</div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 50px; font-size: 12px; color: #666;">
        تم انشاء هذا العقد تلقائياً من نظام الحجز الذكي بتاريخ {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>