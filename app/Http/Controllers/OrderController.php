<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Material;
use App\Models\Order;
use App\Models\OrderMaterial;
use App\Models\ProductionSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $role = strtolower($user->role);
        $employee = Employee::where('user_id', $user->id)->first();
        $client = Client::where('user_id', $user->id)->first();

        $orders = Order::with(['client', 'category', 'designer.user', 'craftsman.user'])
            ->when($role === 'designer' && $employee, fn ($q) => $q->where('designer_id', $employee->id))
            ->when($role === 'craftsman' && $employee, fn ($q) => $q->where('craftsman_id', $employee->id))
            ->when($role === 'client' && $client, fn ($q) => $q->where('client_id', $client->id))
            ->when($request->search, function ($query, $search) {
                $query->where('order_number', 'like', "%{$search}%")
                      ->orWhere('project_title', 'like', "%{$search}%")
                      ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$search}%"));
            })
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->priority, fn ($q, $prio) => $q->where('priority', $prio))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders', 'role'));
    }

    public function create()
    {
        $clients = Client::orderBy('company_name')->get();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $salesManagers = Employee::with('user')->where('department', 'Sales & Accounts')->where('status', 'Active')->get();
        $designers = Employee::with('user')->where('department', 'Design Studio')->where('status', 'Active')->get();
        $craftsmen = Employee::with('user')->whereIn('department', ['Joinery & Woodwork', 'Upholstery & Finishing'])->where('status', 'Active')->get();
        $materials = Material::orderBy('name')->get();

        return view('orders.create', compact('clients', 'categories', 'salesManagers', 'designers', 'craftsmen', 'materials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|string|max:30|unique:orders,order_number',
            'client_id' => 'required|exists:clients,id',
            'category_id' => 'required|exists:categories,id',
            'sales_manager_id' => 'nullable|exists:employees,id',
            'designer_id' => 'nullable|exists:employees,id',
            'craftsman_id' => 'nullable|exists:employees,id',
            'project_title' => 'required|string|max:255',
            'dimensions' => 'nullable|string|max:120',
            'finish_type' => 'nullable|string|max:120',
            'specifications' => 'required|string',
            'blueprint' => 'nullable|file|mimes:pdf,jpg,jpeg,png,dwg,dxf|max:5120',
            'quantity' => 'required|integer|min:1',
            'estimated_hours' => 'required|numeric|min:1',
            'unit_price' => 'required|numeric|min:0',
            'order_date' => 'required|date',
            'delivery_deadline' => 'required|date|after_or_equal:order_date',
            'priority' => 'required|in:Normal,Urgent,Corporate SLA',
            'material_id' => 'nullable|exists:materials,id',
            'material_qty' => 'nullable|numeric|min:0.1',
        ]);

        // Verify material stock if a primary material is selected
        if (!empty($validated['material_id']) && !empty($validated['material_qty'])) {
            $material = Material::findOrFail($validated['material_id']);
            if ($material->available_stock < $validated['material_qty']) {
                return back()->withInput()->withErrors([
                    'material_qty' => "Insufficient available stock for {$material->name} (Available: {$material->available_stock} {$material->unit}).",
                ]);
            }
        }

        $blueprintPath = $request->hasFile('blueprint')
            ? $request->file('blueprint')->store('blueprints', 'public')
            : null;

        $order = Order::create([
            'order_number' => strtoupper($validated['order_number']),
            'client_id' => $validated['client_id'],
            'category_id' => $validated['category_id'],
            'sales_manager_id' => $validated['sales_manager_id'] ?? null,
            'designer_id' => $validated['designer_id'] ?? null,
            'craftsman_id' => $validated['craftsman_id'] ?? null,
            'project_title' => $validated['project_title'],
            'dimensions' => $validated['dimensions'] ?? null,
            'finish_type' => $validated['finish_type'] ?? null,
            'specifications' => $validated['specifications'],
            'blueprint_path' => $blueprintPath,
            'revision_number' => 1,
            'revision_notes' => 'Initial client specification submitted.',
            'quantity' => $validated['quantity'],
            'estimated_hours' => $validated['estimated_hours'],
            'unit_price' => $validated['unit_price'],
            'total_amount' => $validated['quantity'] * $validated['unit_price'],
            'order_date' => $validated['order_date'],
            'delivery_deadline' => $validated['delivery_deadline'],
            'priority' => $validated['priority'],
            'status' => 'Pending Design',
        ]);

        if (!empty($validated['material_id']) && !empty($validated['material_qty'])) {
            $material = Material::find($validated['material_id']);
            OrderMaterial::create([
                'order_id' => $order->id,
                'material_id' => $material->id,
                'quantity_required' => $validated['material_qty'],
                'unit_cost_at_order' => $material->unit_cost,
            ]);
            $material->increment('reserved_quantity', $validated['material_qty']);
        }

        return redirect()->route('orders.index')->with('success', 'Custom order created and materials reserved.');
    }

    public function show(Order $order)
    {
        $order->load(['client', 'category', 'salesManager.user', 'designer.user', 'craftsman.user', 'materials.material']);
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $clients = Client::orderBy('company_name')->get();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $salesManagers = Employee::with('user')->where('department', 'Sales & Accounts')->get();
        $designers = Employee::with('user')->where('department', 'Design Studio')->get();
        $craftsmen = Employee::with('user')->whereIn('department', ['Joinery & Woodwork', 'Upholstery & Finishing'])->get();

        return view('orders.edit', compact('order', 'clients', 'categories', 'salesManagers', 'designers', 'craftsmen'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'project_title' => 'required|string|max:255',
            'dimensions' => 'nullable|string|max:120',
            'finish_type' => 'nullable|string|max:120',
            'specifications' => 'required|string',
            'blueprint' => 'nullable|file|mimes:pdf,jpg,jpeg,png,dwg,dxf|max:5120',
            'revision_notes' => 'nullable|string',
            'designer_id' => 'nullable|exists:employees,id',
            'craftsman_id' => 'nullable|exists:employees,id',
            'delivery_deadline' => 'required|date',
            'priority' => 'required|in:Normal,Urgent,Corporate SLA',
            'status' => 'required|in:Pending Design,Revision Requested,Design Approved,In Production,Quality Check,Ready for Delivery,Delivered,Cancelled',
        ]);

        if ($request->hasFile('blueprint')) {
            $validated['blueprint_path'] = $request->file('blueprint')->store('blueprints', 'public');
        }

        // Increment revision number if specifications or blueprint changed
        if ($validated['specifications'] !== $order->specifications || $request->hasFile('blueprint')) {
            $validated['revision_number'] = $order->revision_number + 1;
        }

        unset($validated['blueprint']);
        $order->update($validated);

        return redirect()->route('orders.show', $order)->with('success', 'Order specifications and production stage updated.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Custom order deleted.');
    }

    // AJAX Endpoint: Live Material Availability & Craftsman Daily Workload Check
    public function checkResources(Request $request)
    {
        $materialInfo = null;
        if ($request->filled('material_id')) {
            $mat = Material::find($request->material_id);
            if ($mat) {
                $materialInfo = [
                    'name' => $mat->name,
                    'available' => $mat->available_stock,
                    'unit' => $mat->unit,
                    'unit_cost' => $mat->unit_cost,
                ];
            }
        }

        $craftsmanInfo = null;
        if ($request->filled('craftsman_id')) {
            $emp = Employee::with('user')->find($request->craftsman_id);
            if ($emp) {
                $date = $request->date ?: date('Y-m-d');
                $bookedHours = (float) ProductionSchedule::where('craftsman_id', $emp->id)
                    ->where('scheduled_date', $date)
                    ->where('status', '!=', 'Delayed')
                    ->sum('allocated_hours');

                $craftsmanInfo = [
                    'name' => $emp->user->name,
                    'capacity' => (float) $emp->daily_capacity_hours,
                    'booked' => $bookedHours,
                    'remaining' => max(0, (float) $emp->daily_capacity_hours - $bookedHours),
                    'date' => $date,
                ];
            }
        }

        return response()->json([
            'material' => $materialInfo,
            'craftsman' => $craftsmanInfo,
        ]);
    }
}
