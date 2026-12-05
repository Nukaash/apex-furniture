@extends('layouts.app')

@section('title', 'Inventory Materials · Apex Interiors')
@section('header', 'Raw Materials & Inventory Control')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('materials.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 210px;" placeholder="SKU, material, or supplier...">
        <select name="material_type" class="form-select form-select-sm" style="width: 185px;">
            <option value="">All Material Types</option>
            @foreach(['Timber & Boards', 'Hardware & Fittings', 'Fabric & Leather', 'Finishes & Adhesives'] as $type)
                <option value="{{ $type }}" {{ request('material_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
            @endforeach
        </select>
        <select name="stock" class="form-select form-select-sm" style="width: 145px;">
            <option value="">All Stock Levels</option>
            <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Low Stock Only</option>
        </select>
        <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
        @if(request()->hasAny(['search', 'material_type', 'stock']))
            <a href="{{ route('materials.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if(in_array(auth()->user()->role, ['admin', 'sales_manager']))
        <a href="{{ route('materials.create') }}" class="btn btn-dark btn-sm">
            <i class="fa-solid fa-plus me-1 text-warning"></i>Add Material
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>SKU</th>
                    <th>Material &amp; Supplier</th>
                    <th>Type</th>
                    <th>In Stock / Reserved</th>
                    <th>Available</th>
                    <th>Unit Cost (UGX)</th>
                    @if(in_array(auth()->user()->role, ['admin', 'sales_manager']))
                        <th class="text-end">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($materials as $mat)
                    <tr>
                        <td class="fw-semibold">{{ $mat->sku }}</td>
                        <td>
                            <div class="fw-semibold">{{ $mat->name }}</div>
                            <small class="text-muted">{{ $mat->supplier_name ?? 'No supplier listed' }}</small>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $mat->material_type }}</span></td>
                        <td class="small">
                            <div>Stock: <strong>{{ $mat->quantity_in_stock }} {{ $mat->unit }}</strong></div>
                            <div class="text-muted">Reserved: {{ $mat->reserved_quantity }} {{ $mat->unit }}</div>
                        </td>
                        <td>
                            @if ($mat->quantity_in_stock <= $mat->reorder_level)
                                <span class="badge bg-danger-subtle text-danger-emphasis">
                                    {{ $mat->available_stock }} {{ $mat->unit }} (Low)
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success-emphasis">
                                    {{ $mat->available_stock }} {{ $mat->unit }}
                                </span>
                            @endif
                        </td>
                        <td>{{ number_format($mat->unit_cost) }}</td>
                        @if(in_array(auth()->user()->role, ['admin', 'sales_manager']))
                            <td class="text-end">
                                <a href="{{ route('materials.edit', $mat) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('materials.destroy', $mat) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this material?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No inventory materials recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($materials->hasPages())
        <div class="card-footer bg-white">
            {{ $materials->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
