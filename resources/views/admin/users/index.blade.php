@extends('admin.layouts.app')

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="feather icon-user-plus"></i> Users</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                <table class="table dataex-html5-selectors">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            <tr>
                                                <td>{{ ucfirst($user->name) }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    @php
                                                        $role = $user->getRoleNames()->first();
                                                    @endphp

                                                    @if ($role === 'admin')
                                                        <span class="badge bg-success">
                                                            <i class="feather icon-check-circle"></i> {{ ucfirst($role) }}
                                                        </span>
                                                    @elseif ($role === 'manager')
                                                        <span class="badge bg-warning">
                                                            <i class="feather icon-check-circle"></i> {{ ucfirst($role) }}
                                                        </span>
                                                    @elseif ($role === 'salesperson')
                                                        <span class="badge bg-info">
                                                            <i class="feather icon-check-circle"></i> {{ ucfirst($role) }}
                                                        </span>
                                                    @endif

                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                                        class="btn btn-primary btn-sm waves-effect waves-light">
                                                        <i class="feather icon-edit"></i>
                                                    </a>

                                                    <form action="{{ route('admin.users.destroy', $user->id) }}"
                                                        method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Are you sure?')"
                                                            class="btn btn-danger btn-sm">
                                                            <i class="feather icon-trash"></i>
                                                        </button>
                                                    </form>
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
