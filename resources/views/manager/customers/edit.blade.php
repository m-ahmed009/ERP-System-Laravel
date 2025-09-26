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
                        <h4 class="card-title">Edit Customer <i class="feather icon-edit"></i></h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form method="POST" action="{{ route('manager.customers.update', $customers->id) }}" class="number-tab-steps wizard-circle">
                                @csrf
                                @method('PUT')

                                <fieldset>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="name">Name *</label>
                                                <input type="text" name="name" value="{{ old('name', $customers->name) }}"
                                                    class="form-control" id="name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="email">Email *</label>
                                                <input type="email" name="email" value="{{ old('email', $customers->email) }}"
                                                    class="form-control" id="email">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="contact">Contact *</label>
                                                <input type="contact" name="contact" value="{{ old('contact', $customers->contact) }}"
                                                    class="form-control" id="contact">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="gst_number">Gst No * (Optional)</label>
                                                <input type="number" name="gst_number" value="{{ old('gst_number', $customers->gst_number) }}"
                                                    class="form-control" id="gst_number">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="address">Address *</label>
                                                <textarea name="address" class="form-control" id="address" rows="3">{{ old('address', $customers->address) }}</textarea>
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
