@extends('layouts.app')

@section('title', 'Add Material · Apex Interiors')
@section('header', 'Add Raw Material to Inventory')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 780px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('materials.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Material SKU</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" class="form-control @error('sku') is-invalid @enderror" placeholder="e.g. MAT-OAK-18" required>
                    @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Material Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. 18mm Marine Oak Plywood Board" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Material Category Type</label>
                    <select name="material_type" class="form-select @error('material_type') is-invalid @enderror" required>
                        <option value="">Select Type...</option>
                        @foreach(['Timber & Boards', 'Hardware & Fittings', 'Fabric & Leather', 'Finishes & Adhesives'] as $type)
                            <option value="{{ $type }}" {{ old('material_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('material_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Unit of Measurement</label>
                    <input type="text" name="unit" value="{{ old('unit') }}" class="form-control @error('unit') is-invalid @enderror" placeholder="e.g. Sheets, Meters, Liters, Pieces" required>
                    @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Opening Quantity in Stock</label>
                    <input type="number" step="0.01" name="quantity_in_stock" value="{{ old('quantity_in_stock', 50) }}" min="0" class="form-control @error('quantity_in_stock') is-invalid @enderror" required>
                    @error('quantity_in_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Low-Stock Reorder Level</label>
                    <input type="number" step="0.01" name="reorder_level" value="{{ old('reorder_level', 10) }}" min="0" class="form-control @error('reorder_level') is-invalid @enderror" required>
                    @error('reorder_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Unit Cost (UGX)</label>
                    <input type="number" step="0.01" name="unit_cost" value="{{ old('unit_cost', 120000) }}" min="0" class="form-control @error('unit_cost') is-invalid @enderror" required>
                    @error('unit_cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Primary Supplier Name (Optional)</label>
                    <input type="text" name="supplier_name" value="{{ old('supplier_name') }}" class="form-control" placeholder="e.g. Nile Timber & Hardware Supplies Ltd">
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Save Material</button>
                <a href="{{ route('materials.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
