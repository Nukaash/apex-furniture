<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $role = strtolower($user->role);
        $client = Client::where('user_id', $user->id)->first();

        $payments = Payment::with(['invoice', 'client', 'recorder'])
            ->when($role === 'client' && $client, fn ($q) => $q->where('client_id', $client->id))
            ->when($request->search, function ($query, $search) {
                $query->where('receipt_number', 'like', "%{$search}%")
                      ->orWhere('reference_no', 'like', "%{$search}%")
                      ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$search}%"));
            })
            ->when($request->payment_stage, fn ($q, $stage) => $q->where('payment_stage', $stage))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', compact('payments', 'role'));
    }

    public function create(Request $request)
    {
        $invoices = Invoice::with('client')->where('balance_due', '>', 0)->latest()->get();
        $selectedInvoiceId = $request->invoice_id;
        return view('payments.create', compact('invoices', 'selectedInvoiceId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'receipt_number' => 'required|string|max:30|unique:payments,receipt_number',
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:1',
            'payment_stage' => 'required|in:Initial Deposit,Milestone Payment,Final Balance,Full Payment',
            'payment_method' => 'required|in:Bank Transfer,Cheque,Mobile Money,Cash',
            'reference_no' => 'nullable|string|max:80',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($validated['invoice_id']);

        if ((float) $validated['amount'] > (float) $invoice->balance_due) {
            return back()->withInput()->withErrors([
                'amount' => 'Payment exceeds remaining invoice balance of UGX ' . number_format($invoice->balance_due) . '.',
            ]);
        }

        Payment::create([
            'receipt_number' => strtoupper($validated['receipt_number']),
            'invoice_id' => $invoice->id,
            'client_id' => $invoice->client_id,
            'recorded_by' => Auth::id(),
            'amount' => $validated['amount'],
            'payment_stage' => $validated['payment_stage'],
            'payment_method' => $validated['payment_method'],
            'reference_no' => $validated['reference_no'] ?? null,
            'payment_date' => $validated['payment_date'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $newPaid = (float) $invoice->amount_paid + (float) $validated['amount'];
        $newBalance = max(0, (float) $invoice->total_amount - $newPaid);

        $invoice->update([
            'amount_paid' => $newPaid,
            'balance_due' => $newBalance,
            'status' => $newBalance <= 0 ? 'Paid' : 'Partially Paid',
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment receipt recorded and invoice balance updated.');
    }

    public function destroy(Payment $payment)
    {
        $invoice = $payment->invoice;
        $newPaid = max(0, (float) $invoice->amount_paid - (float) $payment->amount);
        $newBalance = (float) $invoice->total_amount - $newPaid;

        $invoice->update([
            'amount_paid' => $newPaid,
            'balance_due' => $newBalance,
            'status' => $newPaid <= 0 ? 'Unpaid' : 'Partially Paid',
        ]);

        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment reversed and invoice balance restored.');
    }
}
