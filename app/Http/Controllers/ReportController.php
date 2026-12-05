<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $salesOrders = Order::with(['client', 'category'])
            ->whereBetween('order_date', [$from, $to])
            ->latest('order_date')
            ->get();

        $pipelineOrders = Order::with(['client', 'designer.user', 'craftsman.user'])
            ->whereNotIn('status', ['Delivered', 'Cancelled'])
            ->orderBy('delivery_deadline')
            ->get();

        $unpaidInvoices = Invoice::with(['client', 'order'])
            ->where('balance_due', '>', 0)
            ->orderBy('due_date')
            ->get();

        $collectionsTotal = (float) Payment::whereBetween('payment_date', [$from, $to])->sum('amount');

        return view('reports.index', compact(
            'from',
            'to',
            'salesOrders',
            'pipelineOrders',
            'unpaidInvoices',
            'collectionsTotal'
        ));
    }

    public function exportCsv(Request $request)
    {
        $type = $request->input('type', 'sales');
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $filename = "apex_{$type}_report_" . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($type, $from, $to) {
            $file = fopen('php://output', 'w');

            if ($type === 'pipeline') {
                fputcsv($file, ['Order #', 'Client', 'Project Title', 'Revision', 'Designer', 'Craftsman', 'Deadline', 'Stage']);
                Order::with(['client', 'designer.user', 'craftsman.user'])
                    ->whereNotIn('status', ['Delivered', 'Cancelled'])
                    ->orderBy('delivery_deadline')
                    ->chunk(100, function ($rows) use ($file) {
                        foreach ($rows as $row) {
                            fputcsv($file, [
                                $row->order_number,
                                $row->client->company_name,
                                $row->project_title,
                                'Rev ' . $row->revision_number,
                                $row->designer->user->name ?? 'Unassigned',
                                $row->craftsman->user->name ?? 'Unassigned',
                                $row->delivery_deadline,
                                $row->status,
                            ]);
                        }
                    });
            } elseif ($type === 'unpaid') {
                fputcsv($file, ['Invoice #', 'Client', 'Order #', 'Total (UGX)', 'Paid (UGX)', 'Balance Due (UGX)', 'Due Date', 'Status']);
                Invoice::with(['client', 'order'])
                    ->where('balance_due', '>', 0)
                    ->orderBy('due_date')
                    ->chunk(100, function ($rows) use ($file) {
                        foreach ($rows as $row) {
                            fputcsv($file, [
                                $row->invoice_number,
                                $row->client->company_name,
                                $row->order->order_number,
                                $row->total_amount,
                                $row->amount_paid,
                                $row->balance_due,
                                $row->due_date,
                                $row->status,
                            ]);
                        }
                    });
            } else {
                fputcsv($file, ['Order #', 'Order Date', 'Client', 'Category', 'Project Title', 'Qty', 'Total Amount (UGX)', 'Status']);
                Order::with(['client', 'category'])
                    ->whereBetween('order_date', [$from, $to])
                    ->orderBy('order_date')
                    ->chunk(100, function ($rows) use ($file) {
                        foreach ($rows as $row) {
                            fputcsv($file, [
                                $row->order_number,
                                $row->order_date,
                                $row->client->company_name,
                                $row->category->name,
                                $row->project_title,
                                $row->quantity,
                                $row->total_amount,
                                $row->status,
                            ]);
                        }
                    });
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    public function exportPdf(Request $request)
{
    $type = $request->input('type', 'sales');
    $from = $request->input('from', now()->startOfMonth()->toDateString());
    $to = $request->input('to', now()->toDateString());

    if ($type === 'pipeline') {
        $title = 'Active Production Pipeline Report';
        $rows = Order::with(['client', 'designer.user', 'craftsman.user'])
            ->whereNotIn('status', ['Delivered', 'Cancelled'])
            ->orderBy('delivery_deadline')
            ->get();
    } elseif ($type === 'unpaid') {
        $title = 'Unpaid & Pending Invoices Report';
        $rows = Invoice::with(['client', 'order'])
            ->where('balance_due', '>', 0)
            ->orderBy('due_date')
            ->get();
    } else {
        $title = "Commercial Sales Report ({$from} to {$to})";
        $rows = Order::with(['client', 'category'])
            ->whereBetween('order_date', [$from, $to])
            ->orderBy('order_date')
            ->get();
    }

    $pdf = Pdf::loadView('reports.pdf', compact('type', 'title', 'from', 'to', 'rows'))
        ->setPaper('a4', 'landscape');

    return $pdf->download("apex_{$type}_report_" . date('Ymd') . '.pdf');
}

}
