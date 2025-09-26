@extends('sales.layouts.app')

@section('content')
<section id="column-selectors">
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Total Salesss (Today)</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <h5>Rs. {{ number_format($todaySales, 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Total Sales (This Month)</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <h5>Rs. {{ number_format($monthSales, 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Products Low on Stock</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <ul style="list-style: none; padding-left: 0;">
                            @forelse ($lowStockProducts as $product)
                                <li class="text-danger"><i class="feather icon-alert-octagon"></i> {{ $product->name }} - {{ $product->quantity }} units</li>
                            @empty
                                <li class="text-success">All stocks are good</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div> --}}

        {{-- <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Best Selling Products</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <ul>
                            @forelse ($bestSellingProducts as $product)
                                <li>{{ $product->name }} - {{ $product->sales_count }} sales</li>
                            @empty
                                <li>No sales yet</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
</section>
@endsection
