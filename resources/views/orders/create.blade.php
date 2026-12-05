@extends('layouts.app')

@section('title', 'New Custom Order · Apex Interiors')
@section('header', 'Create Custom Furniture Order')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 920px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Order Number</label>
                    <input type="text" name="order_number" value="{{ old('order_number', 'ORD-' . date('Y') . '-' . rand(100, 999)) }}" class="form-control @error('order_number') is-invalid @enderror" required>
                    @error('order_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Corporate Client</label>
                    <select name="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                        <option value="">Select Client...</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->client_code }} · {{ $client->company_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Product Line / Category</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">Select Category...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} (Lead: {{ $cat->default_lead_days }}d)
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Project / Furniture Title</label>
                    <input type="text" name="project_title" value="{{ old('project_title') }}" class="form-control @error('project_title') is-invalid @enderror" placeholder="e.g. 16-Seater Executive Boardroom Table" required>
                    @error('project_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Dimensions (L x W x H)</label>
                    <input type="text" name="dimensions" value="{{ old('dimensions') }}" class="form-control" placeholder="e.g. 4800mm x 1400mm x 750mm">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Wood / Surface Finish</label>
                    <input type="text" name="finish_type" value="{{ old('finish_type') }}" class="form-control" placeholder="e.g. Matte American Walnut Veneer">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Priority Level</label>
                    <select name="priority" class="form-select" required>
                        <option value="Normal" {{ old('priority') === 'Normal' ? 'selected' : '' }}>Normal</option>
                        <option value="Urgent" {{ old('priority') === 'Urgent' ? 'selected' : '' }}>Urgent</option>
                        <option value="Corporate SLA" {{ old('priority') === 'Corporate SLA' ? 'selected' : '' }}>Corporate SLA</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Detailed Client Specifications</label>
                    <textarea name="specifications" rows="3" class="form-control @error('specifications') is-invalid @enderror" placeholder="Cable grommets, power ports, upholstery fabric grade, edge banding details..." required>{{ old('specifications') }}</textarea>
                    @error('specifications')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Assigned Sales Manager</label>
                    <select name="sales_manager_id" class="form-select">
                        <option value="">Select Sales Manager...</option>
                        @foreach($salesManagers as $sm)
                            <option value="{{ $sm->id }}" {{ old('sales_manager_id') == $sm->id ? 'selected' : '' }}>{{ $sm->user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Assigned Designer</label>
                    <select name="designer_id" class="form-select">
                        <option value="">Select Designer...</option>
                        @foreach($designers as $des)
                            <option value="{{ $des->id }}" {{ old('designer_id') == $des->id ? 'selected' : '' }}>{{ $des->user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Assigned Lead Craftsman</label>
                    <select name="craftsman_id" id="craftsmanSelect" class="form-select">
                        <option value="">Select Craftsman...</option>
                        @foreach($craftsmen as $cr)
                            <option value="{{ $cr->id }}" {{ old('craftsman_id') == $cr->id ? 'selected' : '' }}>
                                {{ $cr->user->name }} ({{ $cr->daily_capacity_hours }}h/day)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Quantity</label>
                    <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" class="form-control @error('quantity') is-invalid @enderror" required>
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Est. Labor Hours</label>
                    <input type="number" step="0.5" name="estimated_hours" value="{{ old('estimated_hours', 16) }}" min="1" class="form-control @error('estimated_hours') is-invalid @enderror" required>
                    @error('estimated_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Unit Price (UGX)</label>
                    <input type="number" step="0.01" name="unit_price" value="{{ old('unit_price', 2500000) }}" min="0" class="form-control @error('unit_price') is-invalid @enderror" required>
                    @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Order Date</label>
                    <input type="date" name="order_date" value="{{ old('order_date', date('Y-m-d')) }}" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Delivery Deadline</label>
                    <input type="date" name="delivery_deadline" id="deadlineInput" value="{{ old('delivery_deadline', date('Y-m-d', strtotime('+14 days'))) }}" class="form-control @error('delivery_deadline') is-invalid @enderror" required>
                    @error('delivery_deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Design Blueprint (PDF/CAD/Image)</label>
                    <input type="file" name="blueprint" class="form-control @error('blueprint') is-invalid @enderror">
                    @error('blueprint')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Primary Raw Material Reservation --}}
                <div class="col-md-7">
                    <label class="form-label small fw-semibold">Primary Material to Reserve (Optional)</label>
                    <select name="material_id" id="materialSelect" class="form-select">
                        <option value="">Select Material...</option>
                        @foreach($materials as $mat)
                            <option value="{{ $mat->id }}" {{ old('material_id') == $mat->id ? 'selected' : '' }}>
                                {{ $mat->sku }} · {{ $mat->name }} ({{ $mat->available_stock }} {{ $mat->unit }} free)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Quantity to Reserve</label>
                    <input type="number" step="0.1" name="material_qty" value="{{ old('material_qty') }}" min="0.1" class="form-control @error('material_qty') is-invalid @enderror" placeholder="e.g. 5">
                    @error('material_qty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Live AJAX Resource & Workload Alert Box --}}
                <div class="col-12">
                    <div id="ajaxResourceBox" class="alert alert-secondary small mb-0 d-none"></div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Create Order &amp; Reserve Stock</button>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const matSelect = document.getElementById('materialSelect');
    const craftSelect = document.getElementById('craftsmanSelect');
    const dateInput = document.getElementById('deadlineInput');
    const infoBox = document.getElementById('ajaxResourceBox');

    async function checkResources() {
        const matId = matSelect.value;
        const craftId = craftSelect.value;
        const date = dateInput.value;

        if (!matId && !craftId) {
            infoBox.classList.add('d-none');
            return;
        }

        const params = new URLSearchParams({ material_id: matId, craftsman_id: craftId, date: date });
        const res = await fetch(`{{ route('orders.check-resources') }}?${params.toString()}`);
        const data = await res.json();

        let lines = [];
        if (data.material) {
            lines.push(`<strong>Material Check:</strong> ${data.material.name} has <strong>${data.material.available} ${data.material.unit}</strong> available in warehouse.`);
        }
        if (data.craftsman) {
            lines.push(`<strong>Craftsman Workload (${data.craftsman.date}):</strong> ${data.craftsman.name} has <strong>${data.craftsman.remaining}h</strong> remaining out of ${data.craftsman.capacity}h daily capacity.`);
        }

        infoBox.innerHTML = lines.join('<br>');
        infoBox.classList.remove('d-none');
    }

    matSelect.addEventListener('change', checkResources);
    craftSelect.addEventListener('change', checkResources);
    dateInput.addEventListener('change', checkResources);
});
</script>
@endsection
