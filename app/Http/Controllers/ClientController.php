<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::with('user')
            ->when($request->search, function ($query, $search) {
                $query->where('client_code', 'like', "%{$search}%")
                      ->orWhere('company_name', 'like', "%{$search}%")
                      ->orWhere('contact_person', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
            })
            ->when($request->industry, fn ($q, $ind) => $q->where('industry', $ind))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'client_code' => 'required|string|max:30|unique:clients,client_code',
            'industry' => 'required|in:Banking & Finance,Hospitality & Hotels,Corporate Office,Education & Healthcare,Retail & Commercial',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'required|string|max:30',
            'alt_phone' => 'nullable|string|max:30',
            'billing_address' => 'required|string|max:255',
            'delivery_address' => 'required|string|max:255',
            'tax_tin' => 'nullable|string|max:50',
            'credit_limit' => 'required|numeric|min:0',
        ]);

        $user = User::create([
            'name' => $validated['contact_person'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'client',
        ]);

        Client::create([
            'user_id' => $user->id,
            'client_code' => strtoupper($validated['client_code']),
            'company_name' => $validated['company_name'],
            'industry' => $validated['industry'],
            'contact_person' => $validated['contact_person'],
            'phone' => $validated['phone'],
            'alt_phone' => $validated['alt_phone'],
            'billing_address' => $validated['billing_address'],
            'delivery_address' => $validated['delivery_address'],
            'tax_tin' => $validated['tax_tin'],
            'credit_limit' => $validated['credit_limit'],
        ]);

        return redirect()->route('clients.index')->with('success', 'Corporate client account and portal login created.');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'client_code' => 'required|string|max:30|unique:clients,client_code,' . $client->id,
            'industry' => 'required|in:Banking & Finance,Hospitality & Hotels,Corporate Office,Education & Healthcare,Retail & Commercial',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $client->user_id,
            'phone' => 'required|string|max:30',
            'alt_phone' => 'nullable|string|max:30',
            'billing_address' => 'required|string|max:255',
            'delivery_address' => 'required|string|max:255',
            'tax_tin' => 'nullable|string|max:50',
            'credit_limit' => 'required|numeric|min:0',
        ]);

        $client->user->update([
            'name' => $validated['contact_person'],
            'email' => $validated['email'],
        ]);

        $client->update([
            'client_code' => strtoupper($validated['client_code']),
            'company_name' => $validated['company_name'],
            'industry' => $validated['industry'],
            'contact_person' => $validated['contact_person'],
            'phone' => $validated['phone'],
            'alt_phone' => $validated['alt_phone'],
            'billing_address' => $validated['billing_address'],
            'delivery_address' => $validated['delivery_address'],
            'tax_tin' => $validated['tax_tin'],
            'credit_limit' => $validated['credit_limit'],
        ]);

        return redirect()->route('clients.index')->with('success', 'Client profile updated successfully.');
    }

    public function destroy(Client $client)
    {
        $client->user->delete();

        return redirect()->route('clients.index')->with('success', 'Client record deleted.');
    }
}
