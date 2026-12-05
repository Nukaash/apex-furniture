@extends('layouts.app')

@section('title', 'Production Schedule · Apex Interiors')
@section('header', 'Workshop Production Schedule & Bay Allocation')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('schedules.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 210px;" placeholder="Schedule #, order #, or task...">
        <select name="workstation" class="form-select form-select-sm" style="width: 210px;">
            <option value="">All Workshop Bays</option>
            @foreach(['Bay A - CNC & Cutting', 'Bay B - Joinery & Assembly', 'Bay C - Upholstery & Foam', 'Bay D - Spray & Finishing'] as $bay)
                <option value="{{ $bay }}" {{ request('workstation') === $bay ? 'selected' : '' }}>{{ $bay }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select form-select-sm" style="width: 145px;">
            <option value="">All Statuses</option>
            @foreach(['Scheduled', 'In Progress', 'Completed', 'Delayed'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
        @if(request()->hasAny(['search', 'workstation', 'status']))
            <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if(in_array($role, ['admin', 'sales_manager']))
        <a href="{{ route('schedules.create') }}" class="btn btn-dark btn-sm">
            <i class="fa-solid fa-plus me-1 text-warning"></i>Allocate Workshop Slot
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Slot #</th>
                    <th>Order &amp; Task</th>
                    <th>Workstation Bay</th>
                    <th>Craftsman</th>
                    <th>Date &amp; Hours</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($schedules as $sch)
                    <tr>
                        <td class="fw-semibold">{{ $sch->schedule_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $sch->order->order_number }} · {{ $sch->stage_task }}</div>
                            <small class="text-muted">{{ $sch->order->client->company_name }}</small>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $sch->workstation }}</span></td>
                        <td class="small fw-semibold">{{ $sch->craftsman->user->name }}</td>
                        <td class="small">
                            <div>{{ \Carbon\Carbon::parse($sch->scheduled_date)->format('d M Y') }}</div>
                            <div class="text-muted">{{ substr($sch->start_time, 0, 5) }}–{{ substr($sch->end_time, 0, 5) }} ({{ $sch->allocated_hours }}h)</div>
                        </td>
                        <td><span class="badge bg-dark text-warning">{{ $sch->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('schedules.edit', $sch) }}" class="btn btn-sm btn-outline-secondary">Update</a>
                            @if(in_array($role, ['admin', 'sales_manager']))
                                <form action="{{ route('schedules.destroy', $sch) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this schedule slot?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No production schedules allocated yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($schedules->hasPages())
        <div class="card-footer bg-white">{{ $schedules->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
