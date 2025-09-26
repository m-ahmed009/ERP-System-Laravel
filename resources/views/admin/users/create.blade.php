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
                        <h4 class="card-title">Create User <i class="feather icon-user-plus"></i></h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.users.store') }}"
                                class="number-tab-steps wizard-circle">
                                @csrf
                                <fieldset>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="name">Full Name *</label>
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
                                                <select name="role" class="form-control">
                                                    <option value="">- Select -</option>
                                                    <option value="admin"
                                                        {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>
                                                        Admin</option>
                                                    <option value="manager"
                                                        {{ old('role', $user->role ?? '') == 'manager' ? 'selected' : '' }}>
                                                        Manager</option>
                                                    <option value="salesperson"
                                                        {{ old('role', $user->role ?? '') == 'salesperson' ? 'selected' : '' }}>
                                                        Salesperson</option>
                                                </select>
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
        });
    </script>
@endsection

@endsection
