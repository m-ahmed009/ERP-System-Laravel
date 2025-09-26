@extends('manager.layouts.app')

@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endsection

@section('content')
    <section id="purchase-form">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Purchase <i class="feather icon-edit"></i></h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form method="POST" action="{{ route('manager.purchases.update', $purchase->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="form-group row">
                                    <label class="col-md-2 col-form-label">Vendor *</label>
                                    <div class="col-md-10">
                                        <select name="vendor_id" class="form-control" required>
                                            <option value="">- Select -</option>
                                            @foreach ($vendors as $vendor)
                                                <option value="{{ $vendor->id }}" @selected($vendor->id == $purchase->vendor_id)>
                                                    {{ $vendor->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div id="products-wrapper">
                                    @foreach ($purchase->purchaseItems as $index => $item)
                                        <div class="form-group row product-row">
                                            <label class="col-md-2 col-form-label">Product *</label>
                                            <div class="col-md-5">
                                                <select name="products[{{ $index }}][product_id]"
                                                    class="form-control product-select" required>
                                                    <option value="">Select Product</option>
                                                    @foreach ($products as $product)
                                                        <option value="{{ $product->id }}" @selected($product->id == $item->product_id)>
                                                            {{ $product->name }} # {{ $product->sku }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="number" name="products[{{ $index }}][quantity]"
                                                    class="form-control quantity-input" placeholder="Quantity" required
                                                    min="1" value="{{ $item->quantity }}">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-product">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>

                                <div class="form-group row">
                                    <div class="col-md-12 text-right">
                                        <button type="button" class="btn btn-sm btn-outline-success" id="add-product">
                                            + Add Another Product
                                        </button>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-4">
                                        <label class="col-form-label">Product Total *</label>
                                        <input type="number" name="product_total" id="product_total" class="form-control"
                                            readonly step="0.01" min="0" placeholder="Product Total"
                                            value="{{ $purchase->product_total }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="col-form-label">Tax (12%) *</label>
                                        <input type="number" name="tax_amount" id="tax_amount" class="form-control"
                                            readonly step="0.01" min="0" placeholder="Tax Amount"
                                            value="{{ $purchase->tax_amount }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="col-form-label">Total Amount *</label>
                                        <input type="number" name="total_amount" id="total_amount" class="form-control"
                                            readonly step="0.01" min="0" placeholder="Total with Tax"
                                            value="{{ $purchase->total_amount }}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary">Update Purchase</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('footer-js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let productIndex = {{ count($purchase->purchaseItems) }};

        let productPrices = @json($products->pluck('price', 'id'));

        $('#add-product').on('click', function() {
            let row = `
                    <div class="form-group row product-row">
                        <label class="col-md-2 col-form-label">Product *</label>
                        <div class="col-md-5">
                            <select name="products[${productIndex}][product_id]" class="form-control product-select" required>
                                <option value="">Select Product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} # {{ $product->sku }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="number" name="products[${productIndex}][quantity]" class="form-control quantity-input"
                                placeholder="Quantity" required min="1">
                        </div>
                        <div class="col-md-1 d-flex align-items-center">
                            <button type="button" class="btn btn-danger btn-sm remove-product">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            $('#products-wrapper').append(row);
            productIndex++;
        });

        $(document).on('change', '.product-select, .quantity-input', function() {
            calculateTotal();
        });
        $(document).on('click', '.remove-product', function() {
            $(this).closest('.product-row').remove();
            calculateTotal(); // Recalculate totals after deletion
        });

        function calculateTotal() {
            let total = 0;

            $('.product-row').each(function() {
                let productId = $(this).find('.product-select').val();
                let quantity = parseFloat($(this).find('.quantity-input').val()) || 0;
                let price = parseFloat(productPrices[productId]) || 0;

                total += quantity * price;
            });

            let taxAmount = (total * 12) / 100;
            let finalAmount = total + taxAmount;

            $('#product_total').val(total.toFixed(2));
            $('#tax_amount').val(taxAmount.toFixed(2));
            $('#total_amount').val(finalAmount.toFixed(2));
        }

        $(document).ready(function() {
            calculateTotal();
        });
    </script>
@endsection
