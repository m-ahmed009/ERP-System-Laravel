@extends('manager.layouts.app')

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="feather icon-users"></i> Customers</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                <table class="table dataex-html5-selectors">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact</th>
                                            <th>Gst</th>
                                            {{-- <th>Address</th> --}}
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($customers as $customer)
                                            <tr>
                                                <td>{{ ucfirst($customer->name) }}</td>
                                                <td>{{ ucfirst($customer->email) }}</td>
                                                <td>{{ ucfirst($customer->contact) }}</td>
                                                <td>{{ ucfirst($customer->gst_number) }}</td>
                                                {{-- <td>{{ ucfirst($customer->address) }}</td> --}}

                                                <td>
                                                    <a href="{{ route('manager.customers.edit', $customer->id) }}"
                                                        class="btn btn-primary btn-sm waves-effect waves-light">
                                                        <i class="feather icon-edit"></i>
                                                    </a>
                                                    <a href="{{ route('manager.customers.show', $customer->id) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="feather icon-eye"></i>
                                                    </a>

                                                    <form action="{{ route('manager.customers.destroy', $customer->id) }}"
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
