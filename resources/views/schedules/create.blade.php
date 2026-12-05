@extends('layouts.app')

@section('title', 'Allocate Workshop Slot · Apex Interiors')
@section('header', 'Allocate Production Schedule')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 820px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('schedules.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Schedule Slot Code</label>
                    <input type="text" name="schedule_code" value="{{ old('schedule_code', 'SCH-' . rand(1000, 9999)) }}" class="form-control @error('schedule_code') is-invalid @enderror" required>
                    @error('schedule_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Custom Order</label>
                    <select name="order_id" class="form-select @error('order_id') is-invalid @enderror" required>
                        <option value="">Select Active Order...</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
                                {{ $order->order_number }} · {{ $order->project_title }} ({{ $order->client->company_name }})
                            </option>
                        @endforeach
                    </select>
                    @error('order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Assigned Craftsman</label>
                    <select name="craftsman_id" id="craftsmanSelect" class="form-select @error('craftsman_id') is-invalid @enderror" required>
                        <option value="">Select Craftsman...</option>
                        @foreach($craftsmen as $cr)
                            <option value="{{ $cr->id }}" {{ old('craftsman_id') == $cr->id ? 'selected' : '' }}>
                                {{ $cr->user->name }} · {{ $cr->specialty }} ({{ $cr->daily_capacity_hours }}h/day)
                            </option>
                        @endforeach
                    </select>
                    @error('craftsman_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Workshop Bay / Workstation</label>
                    <select name="workstation" class="form-select @error('workstation') is-invalid @enderror" required>
                        <option value="">Select Workstation Bay...</option>
                        @foreach(['Bay A - CNC & Cutting', 'Bay B - Joinery & Assembly', 'Bay C - Upholstery & Foam', 'Bay D - Spray & Finishing'] as $bay)
                            <option value="{{ $bay }}" {{ old('workstation') === $bay ? 'selected' : '' }}>{{ $bay }}</option>
                        @endforeach
                    </select>
                    @error('workstation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Scheduled Date</label>
                    <input type="date" name="scheduled_date" id="schedDate" value="{{ old('scheduled_date', date('Y-m-d')) }}" class="form-control @error('scheduled_date') is-invalid @enderror" required>
                    @error('scheduled_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Start Time</label>
                    <input type="time" name="start_time" value="{{ old('start_time', '08:00') }}" class="form-control @error('start_time') is-invalid @enderror" required>
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">End Time</label>
                    <input type="time" name="end_time" value="{{ old('end_time', '12:00') }}" class="form-control @error('end_time') is-invalid @enderror" required>
                    @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Allocated Hours</label>
                    <input type="number" step="0.5" name="allocated_hours" value="{{ old('allocated_hours', 4.0) }}" min="0.5" max="16" class="form-control @error('allocated_hours') is-invalid @enderror" required>
                    @error('allocated_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Production Stage Task</label>
                    <input type="text" name="stage_task" value="{{ old('stage_task') }}" class="form-control @error('stage_task') is-invalid @enderror" placeholder="e.g. Veneer pressing, edge banding, and main frame joinery" required>
                    @error('stage_task')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Workshop Instructions / Notes (Optional)</label>
                    <textarea name="notes" rows="2" class="form-control" placeholder="Safety checks, tooling setup, or quality inspection notes...">{{ old('notes') }}</textarea>
                </div>

                <div class="col-12">
                    <div id="capacityBox" class="alert alert-secondary small mb-0 d-none"></div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Allocate Workshop Slot</button>
                <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const craftSelect = document.getElementById('craftsmanSelect');
    const dateInput = document.getElementById('schedDate');
    const box = document.getElementById('capacityBox');

    async function checkWorkload() {
        if (!craftSelect.value) {
            box.classList.add('d-none');
            return;
        }
        const params = new URLSearchParams({ craftsman_id: craftSelect.value, date: dateInput.value });
        const res = await fetch(`{{ route('orders.check-resources') }}?${params.toString()}`);
        const data = await res.json();
        if (data.craftsman) {
            box.innerHTML = `<strong>Live Craftsman Capacity (${data.craftsman.date}):</strong> ${data.craftsman.name} has <strong>${data.craftsman.booked}h booked</strong> and <strong>${data.craftsman.remaining}h available</strong> (Max: ${data.craftsman.capacity}h/day).`;
            box.classList.remove('d-none');
        }
    }

    craftSelect.addEventListener('change', checkWorkload);
    dateInput.addEventListener('change', checkWorkload);
});
</script>
@endsection
