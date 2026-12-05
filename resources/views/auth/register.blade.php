@extends('layouts.guest')

@section('title', 'Create Account · Apex Custom Furniture')

@section('content')
<div class="border-bottom pb-3 mb-4">
    <h2 class="h4 fw-semibold mb-1">Create client account</h2>
    <p class="text-muted small mb-0">Register to request custom furniture quotes, track orders, and download invoices.</p>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label fw-medium small">Full Name / Contact Person</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. David Okello" required autofocus autocomplete="name">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label fw-medium small">Work Email Address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="david@company.co.ug" required autocomplete="username">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label fw-medium small">Password</label>
        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 8 characters" required autocomplete="new-password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label fw-medium small">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Re-enter password" required autocomplete="new-password">
    </div>

    <button type="submit" class="btn btn-dark w-100 fw-semibold py-2">Create Account</button>

    <p class="text-center small text-muted mt-3 mb-0">
        Already have an account? <a href="{{ route('login') }}" class="fw-semibold text-dark text-decoration-none">Sign in</a>
    </p>
</form>

<p class="text-muted small mt-4 mb-0">
    Internal staff accounts (Sales Managers, Designers, Craftsmen, and Accountants) are created by the System Administrator.
</p>
@endsection
