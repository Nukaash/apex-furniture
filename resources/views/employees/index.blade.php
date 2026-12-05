@extends('layouts.app')

@section('title', 'Employees · Apex Interiors')
@section('header', 'Employees & Workshop Staff')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('employees.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 210px;" placeholder="Code, name, or specialty...">
        <select name="department" class="form-select form-select-sm" style="width: 195px;">
            <option value="">All Departments</option>
            @foreach(['Sales & Accounts', 'Design Studio', 'Joinery & Woodwork', 'Upholstery & Finishing', 'Finance & Billing'] as $dept)
                <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
    </form>

    <a href="{{ route('employees.create') }}" class="btn btn-dark btn-sm">
        <i class="fa-solid fa-plus me-1 text-warning"></i>Add Employee
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Employee</th>
                    <th>System Role</th>
                    <th>Department &amp; Specialty</th>
                    <th>Daily Capacity</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $emp)
                    <tr>
                        <td class="fw-semibold">{{ $emp->employee_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $emp->user->name }}</div>
                            <small class="text-muted">{{ $emp->user->email }} · {{ $emp->phone }}</small>
                        </td>
                        <td><span class="badge bg-dark text-warning text-capitalize">{{ str_replace('_', ' ', $emp->user->role) }}</span></td>
                        <td>
                            <div class="small fw-semibold">{{ $emp->department }}</div>
                            <small class="text-muted">{{ $emp->specialty }}</small>
                        </td>
                        <td>{{ $emp->daily_capacity_hours }} hrs/day</td>
                        <td><span class="badge bg-success-subtle text-success-emphasis">{{ $emp->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this employee?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No employees registered yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($employees->hasPages())
        <div class="card-footer bg-white">{{ $employees->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
