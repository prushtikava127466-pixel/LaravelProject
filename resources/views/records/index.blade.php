@extends('layouts.app')

@section('title', 'Equipment records')

@section('content')
    <div class="section-heading records-title-row"><div><p class="eyebrow">REGISTER · {{ $records->total() }} TOTAL</p><h1>Equipment records</h1><p class="page-subtitle">Review calibration history and keep upcoming work on schedule.</p></div><a class="button button-dark" href="{{ route('records.create') }}"><span>＋</span> Add record</a></div>
    <section class="table-panel records-panel">
        <form class="filter-bar" method="GET" action="{{ route('records.index') }}">
            <label class="search-box"><span aria-hidden="true">⌕</span><input type="search" name="search" value="{{ request('search') }}" placeholder="Search equipment, asset ID, department…" aria-label="Search records"></label>
            <label class="filter-select"><span class="sr-only">Due date filter</span><select name="status"><option value="">All calibration dates</option><option value="due" @selected(request('status') === 'due')>Due within 30 days</option></select></label>
            <button class="button button-dark filter-button" type="submit">Apply filters</button>
            @if (request()->hasAny(['search', 'status']))<a class="clear-filter" href="{{ route('records.index') }}">Clear</a>@endif
        </form>
        @include('records.table', ['records' => $records])
        @if ($records->hasPages())<div class="pagination-wrap">{{ $records->links() }}</div>@endif
    </section>
    <p class="date-note"><span>ⓘ</span> The due filter shows overdue equipment and items due within the next 30 days.</p>
@endsection
