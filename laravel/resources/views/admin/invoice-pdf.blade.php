<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice['invoice_number'] }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .invoice-header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #003155;
            padding-bottom: 20px;
        }
        .invoice-header h1 {
            color: #003155;
            margin: 0;
            font-size: 36px;
        }
        .invoice-header p {
            margin: 5px 0;
            color: #666;
        }
        .invoice-info {
            margin-bottom: 30px;
        }
        .invoice-info table {
            width: 100%;
        }
        .invoice-info td {
            padding: 8px 0;
        }
        .invoice-info .label {
            font-weight: bold;
            width: 150px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        .items-table th {
            background: #003155;
            color: white;
            padding: 12px;
            text-align: left;
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        .items-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .total-section {
            margin-top: 30px;
            text-align: right;
        }
        .total-row {
            margin: 10px 0;
            font-size: 16px;
        }
        .total-row.grand-total {
            font-size: 24px;
            font-weight: bold;
            color: #003155;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #003155;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }
        .status-paid {
            background: #d4edda;
            color: #155724;
        }
        .status-unpaid {
            background: #f8d7da;
            color: #721c24;
        }
        .footer {
            margin-top: 60px;
            text-align: center;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="invoice-header">
        <img src="{{ public_path('laravel/images/wizname-logo.png') }}" alt="WizName" style="max-width: 200px; margin-bottom: 20px;">
        <h1>INVOICE</h1>
        <p>{{ $invoice['invoice_number'] }}</p>
    </div>

    <div class="invoice-info">
        <table>
            <tr>
                <td class="label">Customer:</td>
                <td>{{ $invoice['customer'] }}</td>
                <td class="label" style="text-align: right;">Issue Date:</td>
                <td style="text-align: right;">{{ $invoice['issue_date'] }}</td>
            </tr>
            <tr>
                <td class="label">Status:</td>
                <td>
                    <span class="status-badge status-{{ strtolower($invoice['status']) }}">
                        {{ $invoice['status'] }}
                    </span>
                </td>
                <td class="label" style="text-align: right;">Due Date:</td>
                <td style="text-align: right;">{{ $invoice['due_date'] }}</td>
            </tr>
        </table>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Items</th>
                <th style="text-align: right;"></th>
            </tr>
        </thead>
        <tbody>
            <!-- Items -->
            @foreach($invoice['items'] as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td style="text-align: right;">-</td>
            </tr>
            @endforeach
            
            <!-- Breakdown -->
            <tr style="border-top: 2px solid #003155;">
                <td><strong>Domain Cost</strong></td>
                <td style="text-align: right;">${{ number_format($invoice['domain_cost'], 2) }}</td>
            </tr>
            <tr>
                <td><strong>ICANN Fees</strong></td>
                <td style="text-align: right;">${{ number_format($invoice['icann_fees'], 2) }}</td>
            </tr>
            <tr>
                <td><strong>Domain Total</strong></td>
                <td style="text-align: right;">${{ number_format($invoice['domain_total'], 2) }}</td>
            </tr>
            @if($invoice['hosting_cost'] > 0)
            <tr>
                <td><strong>Hosting Cost</strong></td>
                <td style="text-align: right;">${{ number_format($invoice['hosting_cost'], 2) }}</td>
            </tr>
            @endif
            <tr>
                <td><strong>Subtotal</strong></td>
                <td style="text-align: right;">${{ number_format($invoice['subtotal'], 2) }}</td>
            </tr>
            @if($invoice['discount'] > 0)
            <tr>
                <td><strong>Discount</strong></td>
                <td style="text-align: right; color: #dc3545;">-${{ number_format($invoice['discount'], 2) }}</td>
            </tr>
            @endif
            <tr style="background: #003155; color: white;">
                <td><strong style="font-size: 18px;">GRAND TOTAL</strong></td>
                <td style="text-align: right;"><strong style="font-size: 18px;">${{ number_format($invoice['amount'], 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Thank you for your business!</p>
        <p>This is a computer-generated invoice.</p>
    </div>
</body>
</html>
