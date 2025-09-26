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
                        <h4 class="card-title">Create Customer <i class="feather icon-user-plus"></i></h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form method="POST" action="{{ route('manager.customers.store') }}"
                                class="number-tab-steps wizard-circle">
                                @csrf
                                <fieldset>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="name">Name *</label>
                                                <input type="text" name="name" value="{{ old('name') }}"
                                                    class="form-control" id="name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="email">Email *</label>
                                                <input type="email" name="email" value="{{ old('email') }}"
                                                    class="form-control" id="email">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="contact">Contact *</label>
                                                <input type="contact" name="contact" value="{{ old('contact') }}"
                                                    class="form-control" id="contact">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="gst_number">Gst No * (Optional)</label>
                                                <input type="number" name="gst_number" value="{{ old('gst_number') }}"
                                                    class="form-control" id="gst_number">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="address">Address *</label>
                                                <textarea name="address" class="form-control" id="address" rows="3">{{ old('address') }}</textarea>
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

@endsection

@endsection
