@extends('manager.layouts.app')

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="feather icon-users"></i> Purchases</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Invoice No</th>
                                            <th>Vendor Name</th>
                                            <th>Total Quantity</th>
                                            <th>Purchase Date</th>
                                            <th>Total Amount (12% Tax)</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($purchases as $purchase)
                                            <tr>
                                                <td>{{ $purchase->invoice_no }}</td>
                                                <td>{{ ucfirst($purchase->vendor->name ?? '-') }}</td>
                                                <td>{{ $purchase->purchaseItems->sum('quantity') }}</td>
                                                <td>{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M Y') }}</td>
                                                <td>$ {{ number_format($purchase->total_amount ?? 0, 2) }}</td>


                                                <td>
                                                    <a href="{{ route('manager.purchases.edit', $purchase->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="feather icon-edit"></i>
                                                    </a>
                                                    <a href="{{ route('manager.purchases.show', $purchase->id) }}" class="btn btn-sm btn-info">
                                                        <i class="feather icon-eye"></i>
                                                    </a>
                                                    <form action="{{ route('manager.purchases.destroy', $purchase->id) }}" method="POST"
                                                          style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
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
