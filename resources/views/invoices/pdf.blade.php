<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        .top { border-bottom: 2px solid #212529; padding-bottom: 10px; margin-bottom: 18px; }
        .top h2 { margin: 0 0 4px; font-size: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #ccc; padding: 7px 9px; }
        th { background-color: #f3f4f6; text-align: left; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="top">
        <h2>APEX CUSTOM FURNITURE &amp; COMMERCIAL INTERIORS LTD</h2>
        <div>Industrial Area, Kampala · Commercial Fit-Out &amp; Joinery Division</div>
        <div style="margin-top: 8px;"><strong>TAX INVOICE: {{ $invoice->invoice_number }}</strong> ({{ $invoice->status }})</div>
    </div>

    <p>
        <strong>Billed To:</strong> {{ $invoice->client->company_name }} (Attn: {{ $invoice->client->contact_person }})<br>
        <strong>Address:</strong> {{ $invoice->client->billing_address }} @if($invoice->client->tax_tin) · <strong>TIN:</strong> {{ $invoice->client->tax_tin }} @endif<br>
        <strong>Order Ref:</strong> {{ $invoice->order->order_number }} · <strong>Issue Date:</strong> {{ $invoice->issue_date }} · <strong>Due Date:</strong> {{ $invoice->due_date }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Item Description</th>
                <th>Qty</th>
                <th class="text-right">Amount (UGX)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $invoice->order->project_title }} ({{ $invoice->order->dimensions ?? 'Custom' }})</td>
                <td>{{ $invoice->order->quantity }}</td>
                <td class="text-right">{{ number_format($invoice->subtotal) }}</td>
            </tr>
            <tr>
                <td colspan="2" class="text-right"><strong>Subtotal</strong></td>
                <td class="text-right">{{ number_format($invoice->subtotal) }}</td>
            </tr>
            <tr>
                <td colspan="2" class="text-right"><strong>VAT Tax</strong></td>
                <td class="text-right">{{ number_format($invoice->tax_amount) }}</td>
            </tr>
            <tr>
                <td colspan="2" class="text-right"><strong>Total Invoice Amount</strong></td>
                <td class="text-right"><strong>UGX {{ number_format($invoice->total_amount) }}</strong></td>
            </tr>
            <tr>
                <td colspan="2" class="text-right"><strong>Total Paid</strong></td>
                <td class="text-right">UGX {{ number_format($invoice->amount_paid) }}</td>
            </tr>
            <tr>
                <td colspan="2" class="text-right"><strong>Balance Due</strong></td>
                <td class="text-right"><strong>UGX {{ number_format($invoice->balance_due) }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
