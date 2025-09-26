@extends('sales.layouts.app')

@section('css')
<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        background-color: #f8f9fa;
    }
    .invoice-container {
        max-width: 800px;
        margin: 30px auto;
        background: #fff;
        padding: 30px;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #dee2e6;
        padding: 8px;
        text-align: left;
    }
    th {
        background-color: #f1f1f1;
    }
    .text-right {
        text-align: right;
    }
    .totals {
        width: 100%;
        max-width: 300px;
        float: right;
        margin-top: 20px;
    }
    .footer {
        margin-top: 50px;
        text-align: center;
        font-size: 14px;
        color: #6c757d;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="invoice-container">
        <div class="text-center mb-4">
            <h2>{{ config('app.name') }}</h2>
            <h4>Sales Invoice</h4>
        </div>

        <div class="details">
            <table>
                <tr>
                    <td width="50%">
                        <strong>Invoice #:</strong> {{ $invoice->invoice_no }}<br>
                        <strong>Purchase Date:</strong> {{ \Carbon\Carbon::parse($invoice->sale_date)->format('d M Y') }}<br>
                        <strong>Salesperson:</strong> {{ ucfirst(Auth::user()->name) }}
                    </td>
                    <td>
                        <strong>Bill To:</strong><br>
                        <strong>Customer: </strong>{{ $invoice->customer->name }}<br>
                        <strong>Address: </strong>{{ $invoice->customer->address }}<br>
                        <strong>Phone: </strong>{{ $invoice->customer->contact }}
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

        <div class="totals">
            <table>
                <tr>
                    {{-- <th>Subtotal:</th>
                    <td class="text-right">{{ number_format($invoice->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <th>Discount:</th>
                    <td class="text-right">-{{ number_format($invoice->discount_amount, 2) }}</td>
                </tr>
                <tr>
                    <th>Tax:</th>
                    <td class="text-right">{{ number_format($invoice->tax_amount, 2) }}</td>
                </tr> --}}
                <tr>
                    <th>Total Amount:</th>
                    <td class="text-right"><strong>{{ number_format($invoice->total_amount, 2) }}</strong></td>
                </tr>
            </table>
        </div>

        <div class="mt-4">
            {{-- <p><strong>Payment Method:</strong> {{ $invoice->payment_method }}</p> --}}
            <p class="mt-3">
                <strong>Terms & Conditions:</strong><br>
                1. Goods once sold will not be taken back.<br>
                2. Payment due within 7 days.
            </p>
        </div>

        <div class="footer mt-5 mx-5">
            <p class="text-center">Thank you for your business!</p>
            <div class="mt-3 d-print-none">
                <button class="btn btn-success me-2" onclick="window.print()"><i class="feather icon-printer"></i> Print</button>
                @if($invoice)
                    <a href="{{ route('sales.invoice.download', $invoice->id) }}" class="btn btn-warning">
                        <i class="feather icon-download"></i>  PDF
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
