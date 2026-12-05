<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $role = strtolower($user->role);
        $client = Client::where('user_id', $user->id)->first();

        $invoices = Invoice::with(['client', 'order'])
            ->when($role === 'client' && $client, fn ($q) => $q->where('client_id', $client->id))
            ->when($request->search, function ($query, $search) {
                $query->where('invoice_number', 'like', "%{$search}%")
                      ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$search}%"))
                      ->orWhereHas('order', fn ($o) => $o->where('order_number', 'like', "%{$search}%"));
            })
            ->when($request->status, fn ($q, $st) => $q->where('status', $st))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('invoices.index', compact('invoices', 'role'));
    }

    public function create()
    {
        $orders = Order::with('client')->whereNotIn('status', ['Cancelled'])->latest()->get();
        return view('invoices.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => 'required|string|max:30|unique:invoices,invoice_number',
            'order_id' => 'required|exists:orders,id',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'notes' => 'nullable|string',
        ]);

        $order = Order::findOrFail($validated['order_id']);
        $subtotal = (float) $order->total_amount;
        $taxAmount = round($subtotal * ((float) $validated['tax_rate'] / 100), 2);
        $totalAmount = $subtotal + $taxAmount;

        Invoice::create([
            'invoice_number' => strtoupper($validated['invoice_number']),
            'order_id' => $order->id,
            'client_id' => $order->client_id,
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
            'amount_paid' => 0,
            'balance_due' => $totalAmount,
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'status' => 'Unpaid',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('invoices.index')->with('success', 'Commercial invoice generated successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'order', 'payments.recorder']);
        return view('invoices.show', compact('invoice'));
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }
    public function downloadPdf(Invoice $invoice)
{
    $invoice->load(['client', 'order', 'payments']);

    $pdf = Pdf::loadView('invoices.pdf', compact('invoice'))
        ->setPaper('a4', 'portrait');

    return $pdf->download("{$invoice->invoice_number}.pdf");
}

}
