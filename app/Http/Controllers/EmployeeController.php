<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::with('user')
            ->when($request->search, function ($query, $search) {
                $query->where('employee_code', 'like', "%{$search}%")
                      ->orWhere('specialty', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")
                                                         ->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($request->department, fn ($q, $dept) => $q->where('department', $dept))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:sales_manager,designer,craftsman,accountant,admin',
            'employee_code' => 'required|string|max:30|unique:employees,employee_code',
            'department' => 'required|in:Sales & Accounts,Design Studio,Joinery & Woodwork,Upholstery & Finishing,Finance & Billing',
            'specialty' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'daily_capacity_hours' => 'required|numeric|min:1|max:24',
            'hourly_rate' => 'required|numeric|min:0',
            'status' => 'required|in:Active,On Leave',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        Employee::create([
            'user_id' => $user->id,
            'employee_code' => strtoupper($validated['employee_code']),
            'department' => $validated['department'],
            'specialty' => $validated['specialty'],
            'phone' => $validated['phone'],
            'daily_capacity_hours' => $validated['daily_capacity_hours'],
            'hourly_rate' => $validated['hourly_rate'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee profile and system login created.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->user_id,
            'role' => 'required|in:sales_manager,designer,craftsman,accountant,admin',
            'employee_code' => 'required|string|max:30|unique:employees,employee_code,' . $employee->id,
            'department' => 'required|in:Sales & Accounts,Design Studio,Joinery & Woodwork,Upholstery & Finishing,Finance & Billing',
            'specialty' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'daily_capacity_hours' => 'required|numeric|min:1|max:24',
            'hourly_rate' => 'required|numeric|min:0',
            'status' => 'required|in:Active,On Leave',
        ]);

        $employee->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ]);

        $employee->update([
            'employee_code' => strtoupper($validated['employee_code']),
            'department' => $validated['department'],
            'specialty' => $validated['specialty'],
            'phone' => $validated['phone'],
            'daily_capacity_hours' => $validated['daily_capacity_hours'],
            'hourly_rate' => $validated['hourly_rate'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee profile updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->user->delete();

        return redirect()->route('employees.index')->with('success', 'Employee removed.');
    }
}
