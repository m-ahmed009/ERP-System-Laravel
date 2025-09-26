@extends('admin.layouts.app')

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
                            <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="number-tab-steps wizard-circle">
                                @csrf
                                @method('PUT')

                                <fieldset>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="name">Full Name *</label>
                                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                                    class="form-control" id="name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="email">Email *</label>
                                                <input type="email" name="email"
                                                    value="{{ old('email', $user->email) }}" class="form-control"
                                                    id="email">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="password">Password *</label>
                                                <div class="input-group">
                                                    <input type="password" name="password" value="{{ old('password') }}"
                                                        class="form-control" id="password">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text" id="eye">
                                                            <i class="feather icon-eye" id="eye-icon"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="password_confirmation">Confirm Password *</label>
                                                <div class="input-group">
                                                    <input type="password" name="password_confirmation" class="form-control"
                                                        id="password_confirmation">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text" id="toggle-password-confirm">
                                                            <i class="feather icon-eye" id="eye-icon-confirm"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="role">Role *</label>
                                                @php
                                                    $selectedRole = $user->getRoleNames()->first(); // Gets 'admin', 'manager', or 'salesperson'
                                                @endphp

                                                <select name="role" class="form-control">
                                                    <option value="admin" @selected($selectedRole == 'admin')>Admin</option>
                                                    <option value="manager" @selected($selectedRole == 'manager')>Manager</option>
                                                    <option value="salesperson" @selected($selectedRole == 'salesperson')>Salesperson
                                                    </option>
                                                </select>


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
