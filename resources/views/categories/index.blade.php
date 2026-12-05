@extends('layouts.app')

@section('title', 'Product Categories · Apex Interiors')
@section('header', 'Product Lines & Categories')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('categories.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 220px;" placeholder="Code, name, or description...">
        <select name="status" class="form-select form-select-sm" style="width: 145px;">
            <option value="">All Statuses</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
    </form>

    <a href="{{ route('categories.create') }}" class="btn btn-dark btn-sm">
        <i class="bi bi-plus-lg me-1 text-warning"></i>Add Product Category
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Category Name</th>
                    <th>Lead Time</th>
                    <th>Base Price (UGX)</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="fw-semibold text-dark">{{ $category->code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $category->name }}</div>
                            <small class="text-muted">{{ Str::limit($category->description, 60) ?? '—' }}</small>
                        </td>
                        <td>{{ $category->default_lead_days }} days</td>
                        <td class="fw-semibold">{{ number_format($category->base_price) }}</td>
                        <td>
                            @if ($category->is_active)
                                <span class="badge bg-success-subtle text-success-emphasis">Active</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary-emphasis">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product category?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No product categories configured yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($categories->hasPages())
        <div class="card-footer bg-white">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
