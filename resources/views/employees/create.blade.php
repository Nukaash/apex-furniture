@extends('layouts.app')

@section('title', 'Add Employee · Apex Interiors')
@section('header', 'Register Employee & System Role')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 820px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('employees.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Employee Code</label>
                    <input type="text" name="employee_code" value="{{ old('employee_code') }}" class="form-control @error('employee_code') is-invalid @enderror" placeholder="e.g. EMP-001" required>
                    @error('employee_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Samuel Kato" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Work Email (System Login)</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="samuel@apexinteriors.co.ug" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Initial Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 6 characters" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">System Role</label>
                    <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="">Select Role...</option>
                        <option value="sales_manager" {{ old('role') === 'sales_manager' ? 'selected' : '' }}>Sales Manager</option>
                        <option value="designer" {{ old('role') === 'designer' ? 'selected' : '' }}>Furniture Designer</option>
                        <option value="craftsman" {{ old('role') === 'craftsman' ? 'selected' : '' }}>Workshop Craftsman</option>
                        <option value="accountant" {{ old('role') === 'accountant' ? 'selected' : '' }}>Accountant</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Department</label>
                    <select name="department" class="form-select @error('department') is-invalid @enderror" required>
                        <option value="">Select Department...</option>
                        @foreach(['Sales & Accounts', 'Design Studio', 'Joinery & Woodwork', 'Upholstery & Finishing', 'Finance & Billing'] as $dept)
                            <option value="{{ $dept }}" {{ old('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                    @error('department')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Trade / Technical Specialty</label>
                    <input type="text" name="specialty" value="{{ old('specialty') }}" class="form-control @error('specialty') is-invalid @enderror" placeholder="e.g. 3D CAD, Solid Hardwood, CNC" required>
                    @error('specialty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="+256 700 000000" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Daily Capacity (Hours)</label>
                    <input type="number" step="0.5" name="daily_capacity_hours" value="{{ old('daily_capacity_hours', 8.0) }}" min="1" max="24" class="form-control @error('daily_capacity_hours') is-invalid @enderror" required>
                    @error('daily_capacity_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Hourly Labor Rate (UGX)</label>
                    <input type="number" step="0.01" name="hourly_rate" value="{{ old('hourly_rate', 15000) }}" min="0" class="form-control @error('hourly_rate') is-invalid @enderror" required>
                    @error('hourly_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Employment Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="On Leave" {{ old('status') === 'On Leave' ? 'selected' : '' }}>On Leave</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Create Employee</button>
                <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
