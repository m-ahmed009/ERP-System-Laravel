<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Invoice PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            background-color: #fff;
            margin: 0;
            padding: 20px;
        }

        .invoice-container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #dee2e6;
        }

        h2, h4 {
            text-align: center;
            margin: 0;
        }

        .details, .totals, table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        table th, table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #f1f1f1;
        }

        .text-right {
            text-align: right;
        }

        .totals th, .totals td {
            border: none;
            padding: 5px 8px;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #555;
        }

        .section {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <h2>{{ config('app.name') }}</h2>
        <h4>Sales Invoice</h4>

        <div class="section">
            <table>
                <tr>
                    <td width="50%">
                        <strong>Invoice #:</strong> {{ $invoice->invoice_no }}<br>
                        <strong>Purchase Date:</strong> {{ \Carbon\Carbon::parse($invoice->sale_date)->format('d M Y') }}<br>
                        {{-- <strong>Salesperson:</strong> {{ $invoice->created_by ?? 'N/A' }} --}}
                        <strong>Salesperson:</strong> {{ ucfirst(Auth::user()->name) ?? 'N/A' }}
                    </td>
                    <td>
                        <strong>Bill To:</strong><br>
                        {{ $invoice->customer->name }}<br>
                        {{ $invoice->customer->address }}<br>
                        {{ $invoice->customer->contact }}
                    </td>
                </tr>
            </table>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Discount</th>
                    <th>Tax</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->saleItems as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->sale_price, 2) }}</td>
                    <td>{{ $item->discount }}%</td>
                    <td>{{ $item->tax_percent }}%</td>
                    <td>{{ number_format($item->items_total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="section">
            <table class="totals" align="right">
                <tr>
                    {{-- <th>Subtotal:</th>
                    <td class="text-right">{{ number_format($invoice->subtotal ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <th>Discount:</th>
                    <td class="text-right">-{{ number_format($invoice->discount_amount ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <th>Tax:</th>
                    <td class="text-right">{{ number_format($invoice->tax_amount ?? 0, 2) }}</td>
                </tr> --}}
                <tr>
                    <th>Total Amount:</th>
                    <td class="text-right"><strong>{{ number_format($invoice->total_amount ?? 0, 2) }}</strong></td>
                </tr>
            </table>
        </div>

        <div class="section">
            {{-- <p><strong>Payment Method:</strong> {{ $invoice->payment_method ?? 'N/A' }}</p> --}}
            <p>
                <strong>Terms & Conditions:</strong><br>
                1. Goods once sold will not be taken back.<br>
                2. Payment due within 7 days.
            </p>
        </div>

        <div class="footer mx-5">
            <p>Thank you for your business!</p>
        </div>
    </div>
</body>
</html>
