@extends('layouts.app')

@section('title', 'Payment receipt')

@section('content')
    <div class="receipt-toolbar"><a class="back-link" href="{{ route('admin.payments') }}">← Payment register</a><button class="button button-dark no-print" type="button" onclick="window.print()">Print / Save as PDF <span>↗</span></button></div>
    <article class="receipt-sheet">
        <div class="receipt-header"><div class="receipt-brand"><span class="brand-mark">+</span><span><strong>Calibration Office</strong><small>Medical equipment services</small></span></div><div class="receipt-paid"><span class="status-pill status-not-due"><i></i>Payment received</span></div></div>
        <div class="receipt-title"><div><p class="eyebrow">PAYMENT CONFIRMATION</p><h1>Receipt</h1></div><div class="receipt-number"><span>RECEIPT NUMBER</span><strong>{{ $record->receipt_number }}</strong></div></div>
        <div class="receipt-rule"></div>
        <div class="receipt-info-grid"><div><span class="receipt-label">Received from / department</span><strong>{{ $record->department }}</strong><small>{{ $record->responsible_technician }}</small></div><div><span class="receipt-label">Date confirmed</span><strong>{{ $record->paid_at?->format('F j, Y') }}</strong><small>{{ $record->paid_at?->format('g:i A') }}</small></div></div>
        <h2 class="receipt-section-title">Calibration service</h2>
        <div class="receipt-line-item"><div><strong>{{ $record->equipment_name }}</strong><span>Asset / serial: {{ $record->asset_number }}</span></div><strong>₹{{ number_format((float) $record->fee_amount, 2) }}</strong></div>
        <div class="receipt-total"><span>Total received <small>INR</small></span><strong>₹{{ number_format((float) $record->fee_amount, 2) }}</strong></div>
        <div class="receipt-footer"><span>Payment was manually confirmed by an administrator.</span><span>Keep this receipt for your records.</span></div>
    </article>
@endsection
