<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .header { border-bottom: 2px solid #212529; padding-bottom: 8px; margin-bottom: 14px; }
        .header h2 { margin: 0; font-size: 16px; }
        .header small { color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background-color: #212529; color: #fff; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>APEX CUSTOM FURNITURE &amp; COMMERCIAL INTERIORS LTD</h2>
        <small>{{ $title }} · Generated {{ now()->format('d M Y H:i') }}</small>
    </div>

    <table>
        <thead>
            @if($type === 'pipeline')
                <tr>
                    <th>Order #</th>
                    <th>Client</th>
                    <th>Project Title</th>
                    <th>Rev</th>
                    <th>Designer</th>
                    <th>Craftsman</th>
                    <th>Deadline</th>
                    <th>Stage</th>
                </tr>
            @elseif($type === 'unpaid')
                <tr>
                    <th>Invoice #</th>
                    <th>Client</th>
                    <th>Order #</th>
                    <th class="text-right">Total (UGX)</th>
                    <th class="text-right">Paid (UGX)</th>
                    <th class="text-right">Balance Due (UGX)</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            @else
                <tr>
                    <th>Order #</th>
                    <th>Order Date</th>
                    <th>Client</th>
                    <th>Category</th>
                    <th>Project Title</th>
                    <th class="text-right">Total Amount (UGX)</th>
                    <th>Status</th>
                </tr>
            @endif
        </thead>
        <tbody>
            @foreach($rows as $row)
                @if($type === 'pipeline')
                    <tr>
                        <td>{{ $row->order_number }}</td>
                        <td>{{ $row->client->company_name }}</td>
                        <td>{{ $row->project_title }}</td>
                        <td>Rev {{ $row->revision_number }}</td>
                        <td>{{ $row->designer->user->name ?? 'Unassigned' }}</td>
                        <td>{{ $row->craftsman->user->name ?? 'Unassigned' }}</td>
                        <td>{{ $row->delivery_deadline }}</td>
                        <td>{{ $row->status }}</td>
                    </tr>
                @elseif($type === 'unpaid')
                    <tr>
                        <td>{{ $row->invoice_number }}</td>
                        <td>{{ $row->client->company_name }}</td>
                        <td>{{ $row->order->order_number }}</td>
                        <td class="text-right">{{ number_format($row->total_amount) }}</td>
                        <td class="text-right">{{ number_format($row->amount_paid) }}</td>
                        <td class="text-right"><strong>{{ number_format($row->balance_due) }}</strong></td>
                        <td>{{ $row->due_date }}</td>
                        <td>{{ $row->status }}</td>
                    </tr>
                @else
                    <tr>
                        <td>{{ $row->order_number }}</td>
                        <td>{{ $row->order_date }}</td>
                        <td>{{ $row->client->company_name }}</td>
                        <td>{{ $row->category->name }}</td>
                        <td>{{ $row->project_title }}</td>
                        <td class="text-right">{{ number_format($row->total_amount) }}</td>
                        <td>{{ $row->status }}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</body>
</html>
