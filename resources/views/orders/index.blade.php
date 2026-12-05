@extends('layouts.app')

@section('title', 'Custom Orders · Apex Interiors')
@section('header', 'Custom Furniture Orders & Pipeline')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('orders.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 210px;" placeholder="Order #, project, or client...">
        <select name="status" class="form-select form-select-sm" style="width: 175px;">
            <option value="">All Production Stages</option>
            @foreach(['Pending Design', 'Revision Requested', 'Design Approved', 'In Production', 'Quality Check', 'Ready for Delivery', 'Delivered', 'Cancelled'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        <select name="priority" class="form-select form-select-sm" style="width: 150px;">
            <option value="">All Priorities</option>
            @foreach(['Normal', 'Urgent', 'Corporate SLA'] as $pr)
                <option value="{{ $pr }}" {{ request('priority') === $pr ? 'selected' : '' }}>{{ $pr }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
        @if(request()->hasAny(['search', 'status', 'priority']))
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if(in_array($role, ['admin', 'sales_manager']))
        <a href="{{ route('orders.create') }}" class="btn btn-dark btn-sm">
            <i class="fa-solid fa-plus me-1 text-warning"></i>New Custom Order
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order #</th>
                    <th>Client &amp; Project</th>
                    <th>Assigned Team</th>
                    <th>Deadline</th>
                    <th>Total (UGX)</th>
                    <th>Stage</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $order->order_number }}</div>
                            <span class="badge bg-light text-dark border small">Rev {{ $order->revision_number }}</span>
                            @if($order->priority !== 'Normal')
                                <span class="badge bg-danger-subtle text-danger-emphasis small">{{ $order->priority }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $order->project_title }}</div>
                            <small class="text-muted">{{ $order->client->company_name }} · {{ $order->category->name }} (Qty: {{ $order->quantity }})</small>
                        </td>
                        <td class="small">
                            <div>Designer: <strong>{{ $order->designer->user->name ?? 'Unassigned' }}</strong></div>
                            <div class="text-muted">Craftsman: {{ $order->craftsman->user->name ?? 'Unassigned' }}</div>
                        </td>
                        <td class="small">{{ \Carbon\Carbon::parse($order->delivery_deadline)->format('d M Y') }}</td>
                        <td class="fw-semibold">{{ number_format($order->total_amount) }}</td>
                        <td><span class="badge bg-dark text-warning">{{ $order->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-dark">Specs</a>
                            @if($role !== 'client')
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-secondary">Update</a>
                            @endif
                            @if(in_array($role, ['admin', 'sales_manager']))
                                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this order?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No custom orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($orders->hasPages())
        <div class="card-footer bg-white">{{ $orders->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
