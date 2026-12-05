<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Order;
use App\Models\ProductionSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductionScheduleController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $role = strtolower($user->role);
        $employee = Employee::where('user_id', $user->id)->first();

        $schedules = ProductionSchedule::with(['order.client', 'craftsman.user'])
            ->when($role === 'craftsman' && $employee, fn ($q) => $q->where('craftsman_id', $employee->id))
            ->when($request->search, function ($query, $search) {
                $query->where('schedule_code', 'like', "%{$search}%")
                      ->orWhere('stage_task', 'like', "%{$search}%")
                      ->orWhereHas('order', fn ($o) => $o->where('order_number', 'like', "%{$search}%")
                                                         ->orWhere('project_title', 'like', "%{$search}%"));
            })
            ->when($request->workstation, fn ($q, $bay) => $q->where('workstation', $bay))
            ->when($request->status, fn ($q, $st) => $q->where('status', $st))
            ->orderByDesc('scheduled_date')
            ->paginate(10)
            ->withQueryString();

        return view('schedules.index', compact('schedules', 'role'));
    }

    public function create()
    {
        $orders = Order::with('client')->whereNotIn('status', ['Delivered', 'Cancelled'])->orderBy('delivery_deadline')->get();
        $craftsmen = Employee::with('user')
            ->whereIn('department', ['Joinery & Woodwork', 'Upholstery & Finishing'])
            ->where('status', 'Active')
            ->get();

        return view('schedules.create', compact('orders', 'craftsmen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'schedule_code' => 'required|string|max:30|unique:production_schedules,schedule_code',
            'order_id' => 'required|exists:orders,id',
            'craftsman_id' => 'required|exists:employees,id',
            'workstation' => 'required|in:Bay A - CNC & Cutting,Bay B - Joinery & Assembly,Bay C - Upholstery & Foam,Bay D - Spray & Finishing',
            'scheduled_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'allocated_hours' => 'required|numeric|min:0.5|max:16',
            'stage_task' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // 1. Check Workstation Bay Time Overlap
        $bayOverlap = ProductionSchedule::where('workstation', $validated['workstation'])
            ->where('scheduled_date', $validated['scheduled_date'])
            ->where('status', '!=', 'Delayed')
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($bayOverlap) {
            return back()->withInput()->withErrors([
                'workstation' => "Workshop conflict: {$validated['workstation']} is already booked during that time window on {$validated['scheduled_date']}.",
            ]);
        }

        // 2. Check Craftsman Daily Capacity Limit
        $craftsman = Employee::with('user')->findOrFail($validated['craftsman_id']);
        $alreadyBooked = (float) ProductionSchedule::where('craftsman_id', $craftsman->id)
            ->where('scheduled_date', $validated['scheduled_date'])
            ->where('status', '!=', 'Delayed')
            ->sum('allocated_hours');

        if (($alreadyBooked + (float) $validated['allocated_hours']) > (float) $craftsman->daily_capacity_hours) {
            $remaining = max(0, (float) $craftsman->daily_capacity_hours - $alreadyBooked);
            return back()->withInput()->withErrors([
                'allocated_hours' => "Capacity exceeded: {$craftsman->user->name} only has {$remaining}h remaining out of {$craftsman->daily_capacity_hours}h on {$validated['scheduled_date']}.",
            ]);
        }

        $validated['schedule_code'] = strtoupper($validated['schedule_code']);
        ProductionSchedule::create($validated);

        return redirect()->route('schedules.index')->with('success', 'Workshop production slot allocated.');
    }

    public function edit(ProductionSchedule $schedule)
    {
        $orders = Order::with('client')->whereNotIn('status', ['Cancelled'])->get();
        $craftsmen = Employee::with('user')
            ->whereIn('department', ['Joinery & Woodwork', 'Upholstery & Finishing'])
            ->get();

        return view('schedules.edit', compact('schedule', 'orders', 'craftsmen'));
    }

    public function update(Request $request, ProductionSchedule $schedule)
    {
        $validated = $request->validate([
            'workstation' => 'required|in:Bay A - CNC & Cutting,Bay B - Joinery & Assembly,Bay C - Upholstery & Foam,Bay D - Spray & Finishing',
            'scheduled_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'allocated_hours' => 'required|numeric|min:0.5|max:16',
            'stage_task' => 'required|string|max:255',
            'status' => 'required|in:Scheduled,In Progress,Completed,Delayed',
            'notes' => 'nullable|string',
        ]);

        $schedule->update($validated);

        return redirect()->route('schedules.index')->with('success', 'Production schedule updated.');
    }

    public function destroy(ProductionSchedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Schedule entry removed.');
    }
}
