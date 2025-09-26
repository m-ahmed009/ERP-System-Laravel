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
                        <h4 class="card-title">Create Products <i class="feather icon-user-plus"></i></h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form method="POST" action="{{ route('manager.products.store') }}"
                                class="number-tab-steps wizard-circle">
                                @csrf
                                <fieldset>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="sku">SKU *</label>
                                                <input type="text" name="sku" class="form-control" id="sku" value="{{ old('sku') }}">
                                            </div>

                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="name">Name *</label>
                                                <input type="text" name="name" value="{{ old('name') }}"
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
                                                <input type="number" name="price" value="{{ old('price') }}"
                                                    class="form-control" id="price">
                                            </div>
                                        </div>
                                        {{-- <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="quantity">Quantity *</label>
                                                <input type="number" name="quantity" value="{{ old('quantity') }}"
                                                    class="form-control" id="quantity">
                                            </div>
                                        </div> --}}
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="tax_percent">Tax percent *</label>
                                                <input type="number" name="tax_percent" value="{{ old('tax_percent') }}"
                                                    class="form-control" id="name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="discount_percent">Discount Percent *</label>
                                                <input type="number" name="discount_percent"
                                                    value="{{ old('discount_percent') }}" class="form-control"
                                                    id="discount_percent">
                                            </div>
                                        </div>
                                </fieldset>
                                <div class="col-md-12">
                                    <button type="submit"
                                        class="btn btn-primary mr-1 mb-1 waves-effect waves-light">Add</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@section('footer-js')
    <script>
        // $(document).ready(function() {


        // });
    </script>
@endsection

@endsection
