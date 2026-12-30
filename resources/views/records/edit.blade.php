@extends('layouts.app')

@section('title', 'Edit calibration record')

@section('content')
    <div class="form-page-heading"><a class="back-link" href="{{ route('records.index') }}">← Equipment records</a><p class="eyebrow">REGISTER · {{ $record->asset_number }}</p><h1>Edit calibration record</h1><p class="page-subtitle">Update this equipment’s details or calibration schedule.</p></div>
    <section class="form-panel"><form method="POST" action="{{ route('records.update', $record) }}">@csrf @method('PUT') @include('records.form', ['record' => $record])<div class="form-actions"><a class="button button-quiet" href="{{ route('records.index') }}">Cancel</a><button class="button button-dark" type="submit">Save changes <span>→</span></button></div></form></section>
@endsection
