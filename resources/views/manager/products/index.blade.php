@extends('manager.layouts.app')

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Products</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                <table class="table dataex-html5-selectors">
                                    <thead>
                                        <tr>
                                            <th>SKU</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Tax</th>
                                            <th>Discount</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td>{{ ucfirst($product->sku) }}</td>
                                                <td>{{ ucfirst($product->name) }}</td>
                                                <td>{{ ucfirst($product->category) }}</td>
                                                <td>{{ number_format($product->price, 2) }}</td>
                                                <td>
                                                    {{ $product->quantity }}
                                                    @if($product->quantity < 10)
                                                      <span style="color:red;">(Low)</span>
                                                    @endif
                                                  </td>
                                                <td>{{ ucfirst($product->tax_percent) }}%</td>
                                                <td>{{ ucfirst($product->discount_percent) }}%</td>

                                                <td>
                                                    <a href="{{ route('manager.products.edit', $product->id) }}"
                                                        class="btn btn-primary btn-sm waves-effect waves-light">
                                                        <i class="feather icon-edit"></i>
                                                    </a>
                                                    <a href="{{ route('manager.products.show', $product->id) }}" class="btn btn-sm btn-info">
                                                        <i class="feather icon-eye"></i>
                                                    </a>

                                                    {{-- <form action="{{ route('manager.products.destroy', $product->id) }}"
                                                        method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Are you sure?')"
                                                            class="btn btn-danger btn-sm">
                                                            <i class="feather icon-trash"></i>
                                                        </button>
                                                    </form> --}}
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
