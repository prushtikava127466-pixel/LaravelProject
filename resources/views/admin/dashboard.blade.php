@extends('layouts.app')

@section('title', 'Admin dashboard')

@section('content')
    <div class="section-heading records-title-row"><div><p class="eyebrow">ADMINISTRATION · PAYMENTS</p><h1>Admin dashboard</h1><p class="page-subtitle">Manage calibration records and confirm service payments.</p></div><a class="button button-dark" href="{{ route('admin.payments') }}">Open payments <span>→</span></a></div>
    <section class="stat-grid admin-stat-grid">
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Calibration records</span><span class="stat-symbol">▤</span></div><div class="stat-number">{{ $recordCount }}</div><div class="stat-note">In the equipment register</div></article>
        <article class="stat-card stat-soon"><div class="stat-top"><span class="stat-label">Payments pending</span><span class="status-dot"></span></div><div class="stat-number">{{ $pendingCount }}</div><div class="stat-note">Awaiting manual confirmation</div></article>
        <article class="stat-card stat-current"><div class="stat-top"><span class="stat-label">Payments confirmed</span><span class="status-dot"></span></div><div class="stat-number">{{ $paidCount }}</div><div class="stat-note">Receipts available online</div></article>
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Confirmed total</span><span class="stat-symbol">₹</span></div><div class="stat-number stat-money">₹{{ number_format($paidTotal, 2) }}</div><div class="stat-note">INR received</div></article>
    </section>
    <section class="table-panel dashboard-table"><div class="panel-heading"><div><p class="eyebrow">ACTION REQUIRED</p><h2>Pending payment confirmation</h2></div><a class="button button-outline" href="{{ route('admin.payments', ['status' => 'pending']) }}">View pending <span>→</span></a></div>
        @if ($pendingRecords->isEmpty())<div class="empty-state"><span class="empty-icon">✓</span><h3>All payments are confirmed</h3><p>There are no pending payments to review.</p></div>@else
            <div class="table-wrap"><table class="records-table admin-table"><thead><tr><th>Equipment / asset</th><th>Department</th><th>Technician</th><th>Amount</th><th>Payment</th><th>Action</th></tr></thead><tbody>@foreach ($pendingRecords as $record)<tr><td><div class="equipment-cell"><span class="equipment-icon">✚</span><span><strong>{{ $record->equipment_name }}</strong><small>{{ $record->asset_number }}</small></span></div></td><td>{{ $record->department }}</td><td>{{ $record->responsible_technician }}</td><td class="due-date">₹{{ number_format((float) $record->fee_amount, 2) }}</td><td><span class="status-pill status-due-soon"><i></i>Pending</span></td><td><a class="row-action-link" href="{{ route('admin.payments') }}">Review</a></td></tr>@endforeach</tbody></table></div>
        @endif
    </section>
    <p class="date-note"><span>ⓘ</span> Payments are marked paid only after an administrator confirms receipt outside this app.</p>
@endsection
