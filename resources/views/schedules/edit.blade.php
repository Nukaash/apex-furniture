@extends('layouts.app')

@section('title', 'Update Schedule · Apex Interiors')
@section('header', 'Update Workshop Schedule · ' . $schedule->schedule_code)

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 820px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('schedules.update', $schedule) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Workshop Bay / Workstation</label>
                    <select name="workstation" class="form-select @error('workstation') is-invalid @enderror" required>
                        @foreach(['Bay A - CNC & Cutting', 'Bay B - Joinery & Assembly', 'Bay C - Upholstery & Foam', 'Bay D - Spray & Finishing'] as $bay)
                            <option value="{{ $bay }}" {{ old('workstation', $schedule->workstation) === $bay ? 'selected' : '' }}>{{ $bay }}</option>
                        @endforeach
                    </select>
                    @error('workstation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Schedule Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach(['Scheduled', 'In Progress', 'Completed', 'Delayed'] as $st)
                            <option value="{{ $st }}" {{ old('status', $schedule->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Scheduled Date</label>
                    <input type="date" name="scheduled_date" value="{{ old('scheduled_date', $schedule->scheduled_date) }}" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Start Time</label>
                    <input type="time" name="start_time" value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">End Time</label>
                    <input type="time" name="end_time" value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Allocated Hours</label>
                    <input type="number" step="0.5" name="allocated_hours" value="{{ old('allocated_hours', $schedule->allocated_hours) }}" min="0.5" max="16" class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Production Stage Task</label>
                    <input type="text" name="stage_task" value="{{ old('stage_task', $schedule->stage_task) }}" class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Workshop Instructions / Notes</label>
                    <textarea name="notes" rows="2" class="form-control">{{ old('notes', $schedule->notes) }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Update Schedule</button>
                <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
