<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>إيصال {{ $payment->receipt_no }} | {{ config('app.name') }}</title>
    <link href="{{ URL::asset('assets/css/rtl.css') }}" rel="stylesheet">
    <style>
        body { background: #fff; padding: 30px; }
        .receipt { max-width: 700px; margin: auto; border: 1px solid #ddd; padding: 30px; }
        .receipt img { height: 90px; }
        @media print { .no-print { display: none; } body { padding: 0; } .receipt { border: 0; } }
    </style>
</head>
<body>
<div class="receipt">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
        <div>
            <h3 class="mb-1">إيصال قبض</h3>
            <div>رقم الإيصال: <strong>{{ $payment->receipt_no }}</strong></div>
            <div>التاريخ: {{ $payment->paid_at->format('Y-m-d') }}</div>
        </div>
        <div class="text-center">@include('layouts.brand', ['height' => '90px'])</div>
    </div>

    <table class="table table-bordered">
        <tr><th style="width:35%">استلمنا من</th><td>{{ $payment->student->guardian->user->name }} (ولي أمر الطالب)</td></tr>
        <tr><th>الطالب</th><td>{{ $payment->student->user->name }}</td></tr>
        <tr><th>الصف / الفصل</th><td>{{ $payment->student->grade->name }} — {{ $payment->student->classroom->name }} — {{ $payment->student->section->name }}</td></tr>
        <tr><th>المبلغ</th><td><strong>@money($payment->amount)</strong></td></tr>
        <tr><th>طريقة الدفع</th><td>{{ $payment->method_name }}@if ($payment->reference) — {{ $payment->reference }}@endif</td></tr>
        @if ($payment->notes)<tr><th>ملاحظات</th><td>{{ $payment->notes }}</td></tr>@endif
        <tr><th>الرصيد المتبقي حالياً</th><td>@money($balance)</td></tr>
    </table>

    <div class="d-flex justify-content-between mt-5">
        <div>المستلم: {{ optional($payment->receiver)->name }}</div>
        <div>التوقيع: ____________________</div>
    </div>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary">طباعة</button>
    </div>
</div>
</body>
</html>
