@extends('layouts.app')

@section('title', 'Payment register')

@section('content')
    <div class="section-heading records-title-row"><div><p class="eyebrow">ADMINISTRATION · INR</p><h1>Payment register</h1><p class="page-subtitle">Confirm incoming payments and open receipts for paid records.</p></div><a class="button button-outline" href="{{ route('admin.dashboard') }}">← Admin overview</a></div>
    <section class="table-panel records-panel">
        <form class="filter-bar" method="GET" action="{{ route('admin.payments') }}">
            <label class="search-box"><span aria-hidden="true">⌕</span><input type="search" name="search" value="{{ request('search') }}" placeholder="Search equipment, asset ID, receipt…" aria-label="Search payments"></label>
            <label class="filter-select"><span class="sr-only">Payment status filter</span><select name="status"><option value="">All payments</option><option value="pending" @selected(request('status') === 'pending')>Pending</option><option value="paid" @selected(request('status') === 'paid')>Paid</option></select></label>
            <button class="button button-dark filter-button" type="submit">Apply filters</button>
            @if (request()->hasAny(['search', 'status']))<a class="clear-filter" href="{{ route('admin.payments') }}">Clear</a>@endif
        </form>
        <div class="table-wrap"><table class="records-table admin-table"><thead><tr><th>Equipment / asset</th><th>Department</th><th>Calibration fee</th><th>Payment status</th><th>Receipt number</th><th>Action</th></tr></thead><tbody>
        @forelse ($records as $record)<tr><td><div class="equipment-cell"><span class="equipment-icon">✚</span><span><strong>{{ $record->equipment_name }}</strong><small>{{ $record->asset_number }}</small></span></div></td><td>{{ $record->department }}</td><td class="due-date">₹{{ number_format((float) $record->fee_amount, 2) }}</td><td><span class="status-pill {{ $record->payment_status === 'paid' ? 'status-not-due' : 'status-due-soon' }}"><i></i>{{ ucfirst($record->payment_status) }}</span></td><td>{{ $record->receipt_number ?: '—' }}</td><td>@if ($record->payment_status === 'paid')<a class="row-action-link" href="{{ route('admin.receipt', $record) }}">Open receipt</a>@else<form method="POST" action="{{ route('admin.payments.confirm', $record) }}" data-confirm="Confirm that ₹{{ number_format((float) $record->fee_amount, 2) }} has been received for {{ $record->asset_number }}?">@csrf<button class="row-action-link" type="submit">Confirm payment</button></form>@endif</td></tr>
        @empty<tr><td colspan="6" class="table-empty">No payments match your filter.</td></tr>@endforelse
        </tbody></table></div>
        @if ($records->hasPages())<div class="pagination-wrap">{{ $records->links() }}</div>@endif
    </section>
    <p class="date-note"><span>ⓘ</span> Confirm payment only after you have verified payment outside this app.</p>
@endsection
