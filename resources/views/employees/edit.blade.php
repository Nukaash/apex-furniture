@extends('layouts.app')

@section('title', 'Edit Employee · Apex Interiors')
@section('header', 'Edit Employee · ' . $employee->employee_code)

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 820px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('employees.update', $employee) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Employee Code</label>
                    <input type="text" name="employee_code" value="{{ old('employee_code', $employee->employee_code) }}" class="form-control @error('employee_code') is-invalid @enderror" required>
                    @error('employee_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $employee->user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Work Email</label>
                    <input type="email" name="email" value="{{ old('email', $employee->user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">System Role</label>
                    <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                        @foreach(['sales_manager' => 'Sales Manager', 'designer' => 'Furniture Designer', 'craftsman' => 'Workshop Craftsman', 'accountant' => 'Accountant', 'admin' => 'Administrator'] as $val => $label)
                            <option value="{{ $val }}" {{ old('role', $employee->user->role) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Department</label>
                    <select name="department" class="form-select @error('department') is-invalid @enderror" required>
                        @foreach(['Sales & Accounts', 'Design Studio', 'Joinery & Woodwork', 'Upholstery & Finishing', 'Finance & Billing'] as $dept)
                            <option value="{{ $dept }}" {{ old('department', $employee->department) === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                    @error('department')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Trade / Technical Specialty</label>
                    <input type="text" name="specialty" value="{{ old('specialty', $employee->specialty) }}" class="form-control @error('specialty') is-invalid @enderror" required>
                    @error('specialty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="form-control @error('phone') is-invalid @enderror" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Daily Capacity (Hrs)</label>
                    <input type="number" step="0.5" name="daily_capacity_hours" value="{{ old('daily_capacity_hours', $employee->daily_capacity_hours) }}" min="1" max="24" class="form-control @error('daily_capacity_hours') is-invalid @enderror" required>
                    @error('daily_capacity_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Hourly Rate (UGX)</label>
                    <input type="number" step="0.01" name="hourly_rate" value="{{ old('hourly_rate', $employee->hourly_rate) }}" min="0" class="form-control @error('hourly_rate') is-invalid @enderror" required>
                    @error('hourly_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="Active" {{ old('status', $employee->status) === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="On Leave" {{ old('status', $employee->status) === 'On Leave' ? 'selected' : '' }}>On Leave</option>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Update Employee</button>
                <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
