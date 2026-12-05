@extends('layouts.guest')

@section('title', 'Sign In · Apex Interiors')

@section('content')
<div class="mb-4">
    <h1 class="h5 fw-bold text-dark mb-1">Staff &amp; Client Sign In</h1>
    <p class="text-muted small mb-0">Access your orders, production schedules, and billing records.</p>
</div>

@if (session('status'))
    <div class="alert alert-success small py-2">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold text-secondary">Work or Client Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@apexinteriors.co.ug" required autofocus autocomplete="username">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-decoration-none" style="color: #9a6b32;">Forgot password?</a>
            @endif
        </div>
        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-check mb-4">
        <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
        <label for="remember_me" class="form-check-label small text-muted">Keep me signed in on this device</label>
    </div>

    <button type="submit" class="btn w-100 text-white fw-semibold py-2" style="background-color: #1c1917;">
        Sign In to Portal
    </button>

    @if (Route::has('register'))
        <div class="text-center border-top pt-3 mt-4">
            <span class="small text-muted">New corporate client?</span>
            <a href="{{ route('register') }}" class="small fw-semibold text-decoration-none ms-1" style="color: #9a6b32;">Register an account</a>
        </div>
    @endif
</form>
@endsection
