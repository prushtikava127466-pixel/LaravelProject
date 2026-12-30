@extends('layouts.app')

@section('title', 'Admin sign in')

@section('content')
    <section class="login-wrap"><div class="login-card"><div class="login-mark">+</div><p class="eyebrow">CALIBRATION OFFICE · ADMIN</p><h1>Administrator sign in</h1><p class="page-subtitle">Sign in to manage records and confirm payments.</p>
        @if ($errors->any())<div class="login-error" role="alert">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('admin.login.submit') }}">@csrf
            <div class="field"><label for="email">Email address</label><input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus></div>
            <div class="field login-password"><label for="password">Password</label><input type="password" id="password" name="password" autocomplete="current-password" required></div>
            <label class="remember-row"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="button button-dark login-button" type="submit">Sign in to admin <span>→</span></button>
        </form>
    </div></section>
@endsection
