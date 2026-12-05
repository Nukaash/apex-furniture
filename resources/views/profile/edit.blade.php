@extends('layouts.app')

@section('title', 'Profile & Settings · Apex Interiors')
@section('header', 'Profile & Account Settings')

@section('content')
<div class="row g-4" style="max-width: 900px;">
    {{-- Profile Info & Avatar Upload --}}
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Profile Information &amp; Avatar</div>
            <div class="card-body p-4">
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success small py-2">Profile updated successfully.</div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="d-flex align-items-center gap-3 mb-3">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="rounded-circle object-fit-cover border" width="60" height="60">
                        @else
                            <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center fs-5 flex-shrink-0" style="width: 60px; height: 60px;">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <label class="form-label small fw-semibold mb-1">Upload Profile Photo</label>
                            <input type="file" name="avatar" class="form-control form-control-sm @error('avatar') is-invalid @enderror">
                            @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-dark px-4">Save Profile</button>
                </form>
            </div>
        </div>
    </div>
    {{-- Update Password --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Change Password</div>
            <div class="card-body p-4">
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success small py-2">Password updated successfully.</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Current Password</label>
                        <input type="password" name="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required>
                        @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">New Password</label>
                        <input type="password" name="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" required>
                        @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-outline-dark w-100">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
