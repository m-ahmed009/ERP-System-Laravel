@extends('sales.layouts.app')

@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endsection

@section('content')
<section id="user-form">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Create Invoice <i class="feather icon-user-plus"></i></h4>
                </div>
                <div class="card-body">
                    {{-- Show errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('sales.invoices.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Customer</label>
                            <select name="customer_id" class="form-control" required>
                                <option value="">-- Select Customer --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <hr>
                        <h5>Products</h5>

                        @php $index = 0; @endphp
                        @foreach($products as $product)
                            <div class="form-row align-items-center mb-2 border p-2 rounded">
                                <div class="col-auto">
                                    <input type="checkbox" class="product-check" data-index="{{ $index }}">
                                </div>
                                <input type="hidden" name="user_id" class="product-check" value="{{ auth()->id() }}">

                                <div class="col">
                                    <label>{{ $product->name }} (Stock: {{ $product->quantity }})</label>
                                    <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}" class="form-control item-field item-field-{{ $index }}" disabled>
                                    <input type="hidden" name="items[{{ $index }}][sale_price]" value="{{ $product->price }}" class="form-control item-field item-field-{{ $index }}" disabled>
                                    <input type="hidden" name="items[{{ $index }}][discount]" value="{{ $product->discount ?? 0 }}" class="form-control item-field item-field-{{ $index }}">
                                    <input type="hidden" name="items[{{ $index }}][tax_percent]" value="{{ $product->tax ?? 0 }}" class="form-control item-field item-field-{{ $index }}">
                                </div>

                                <div class="col-auto">
                                    <input type="number" name="items[{{ $index }}][quantity]" class="form-control quantity-field" placeholder="Qty" min="1" disabled>
                                </div>
                            </div>
                            @php $index++; @endphp
                        @endforeach


                        {{-- Hidden total amount field (optional JS fillable) --}}
                        <input type="hidden" name="total_amount" id="total_amount" value="0">

                        <button type="submit" class="btn btn-primary mt-3">Create Invoice</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('footer-js')
<script>
document.querySelectorAll('.product-check').forEach((checkbox) => {
    checkbox.addEventListener('change', function () {
        let index = this.getAttribute('data-index');
        const qtyInput = document.querySelector(`input[name='items[${index}][quantity]']`);
        const itemFields = document.querySelectorAll(`.item-field-${index}`);

        if (this.checked) {
            qtyInput.disabled = false;
            itemFields.forEach(el => el.disabled = false);
            if (!qtyInput.value || qtyInput.value === '0') {
                qtyInput.value = 1;
            }
        } else {
            qtyInput.disabled = true;
            qtyInput.value = '';
            itemFields.forEach(el => {
                // Instead of disabling, clear their values
                el.value = '';
            });
        }
    });
});


</script>



@endsection
