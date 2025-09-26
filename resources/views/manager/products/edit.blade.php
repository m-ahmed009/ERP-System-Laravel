@extends('manager.layouts.app')

@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endsection


@section('content')
    <section id="user-form">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit User <i class="feather icon-edit"></i></h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form method="POST" action="{{ route('manager.products.update', $products->id) }}"
                                class="number-tab-steps wizard-circle">
                                @csrf
                                @method('PUT')
                                <fieldset>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="sku">SKU *</label>
                                                <input type="text" name="sku" class="form-control" id="sku"
                                                    value="{{ old('sku', $products->sku) }}">
                                            </div>

                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="name">Name *</label>
                                                <input type="text" name="name" value="{{ old('name', $products->name) }}"
                                                    class="form-control" id="name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="category">Category *</label>
                                                <select name="category" class="form-control">
                                                    <option value="">- Select -</option>
                                                    <option value="xyz">xyz</option>
                                                    {{-- <option value="admin"
                                                        {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>
                                                        Admin</option>
                                                    <option value="manager"
                                                        {{ old('role', $user->role ?? '') == 'manager' ? 'selected' : '' }}>
                                                        Manager</option>
                                                    <option value="salesperson"
                                                        {{ old('role', $user->role ?? '') == 'salesperson' ? 'selected' : '' }}>
                                                        Salesperson</option> --}}
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="price">Price *</label>
                                                <input type="number" name="price" value="{{ old('price', $products->price) }}"
                                                    class="form-control" id="price">
                                            </div>
                                        </div>
                                        {{-- <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="quantity">Quantity *</label>
                                                <input type="number" name="quantity" value="{{ old('quantity', $products->quantity) }}"
                                                    class="form-control" id="quantity">
                                            </div>
                                        </div> --}}
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="tax_percent">Tax percent *</label>
                                                <input type="number" name="tax_percent" value="{{ old('tax_percent', $products->tax_percent) }}"
                                                    class="form-control" id="name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="discount_percent">Discount Percent *</label>
                                                <input type="number" name="discount_percent"
                                                    value="{{ old('discount_percent', $products->discount_percent) }}" class="form-control"
                                                    id="discount_percent">
                                            </div>
                                        </div>
                                </fieldset>
                                <div class="col-md-12">
                                    <button type="submit"
                                        class="btn btn-primary mr-1 mb-1 waves-effect waves-light">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@section('footer-js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).ready(function() {

            $("#eye").click(function() {
                if ($("#password").attr("type") === "password") {
                    $("#password").attr("type", "text");
                } else {
                    $("#password").attr("type", "password");
                }
            });

            $("#toggle-password-confirm").click(function() {
                if ($("#password_confirmation").attr("type") === "password") {
                    $("#password_confirmation").attr("type", "text");
                } else {
                    $("#password_confirmation").attr("type", "password");
                }
            });

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    toastr.error("{{ $error }}");
                @endforeach
            @endif

            @if (session('success'))
                toastr.success("{{ session('success') }}");
            @endif

            @if (session('error'))
                toastr.error("{{ session('error') }}");
            @endif
        });
    </script>
@endsection
@endsection
