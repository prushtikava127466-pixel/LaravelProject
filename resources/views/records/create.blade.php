@extends('layouts.app')

@section('title', 'Add calibration record')

@section('content')
    <div class="form-page-heading"><a class="back-link" href="{{ route('records.index') }}">← Equipment records</a><p class="eyebrow">REGISTER · NEW ITEM</p><h1>Add calibration record</h1><p class="page-subtitle">Enter the equipment details and its current calibration schedule.</p></div>
    <section class="form-panel"><form method="POST" action="{{ route('records.store') }}">@csrf @include('records.form', ['record' => null])<div class="form-actions"><a class="button button-quiet" href="{{ route('records.index') }}">Cancel</a><button class="button button-dark" type="submit">Save calibration record <span>→</span></button></div></form></section>
@endsection
