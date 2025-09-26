@extends('sales.layouts.app')

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="feather icon-users"></i> Invoices</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                <table class="table dataex-html5-selectors">
                                    <thead>
                                        <tr>
                                            <th>Invoice #</th>
                                            <th>Customer</th>
                                            <th>Grand Total</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sales as $sale)
                                            <tr>
                                                <td>{{ $sale->invoice_no }}</td>
                                                <td>{{ $sale->customer->name }}</td>
                                                <td>{{ $sale->total_amount }}</td>

                                                <td>
                                                    <a href="{{ route('sales.invoices.edit', $sale->id) }}"
                                                        class="btn btn-primary btn-sm waves-effect waves-light">
                                                        <i class="feather icon-edit"></i>
                                                    </a>
                                                    <a href="{{ route('sales.invoices.show', $sale->id) }}" class="btn btn-sm btn-info">
                                                        <i class="feather icon-eye"></i>
                                                    </a>
                                                    <a href="{{ route('sales.invoice.download', $sale->id) }}" class="btn btn-warning btn-sm">
                                                        <i class="feather icon-download"></i> PDF
                                                    </a>
                                                    <form action="{{ route('sales.invoices.destroy', $sale->id) }}"
                                                        method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Are you sure?')"
                                                            class="btn btn-danger btn-sm">
                                                            <i class="feather icon-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
