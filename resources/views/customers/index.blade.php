@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Customers</h2>
        <a href="{{ route('customers.create') }}" class="btn btn-primary">+ New Customer</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('customers.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="title" class="form-label">Name</label>
                        <input 
                            type="text"
                            name="name"
                            id="name"
                            class="form-control"
                            value="{{ request('name') }}"
                        >
                    </div>
                    <div class="col-md-2">
                        <label for="year" class="form-label">Phone</label>
                        <input 
                            type="text"
                            name="phone" 
                            id="phone"
                            class="form-control"
                            value="{{ request('phone') }}"
                        >
                    </div>
                    <div class="col-md-2">
                        <label for="year" class="form-label">Email</label>
                        <input 
                            type="text"
                            name="email" 
                            id="email"
                            class="form-control"
                            value="{{ request('email') }}"
                        >
                    </div>
                    <div class="col-md-3">
                        <label for="year" class="form-label">Address</label>
                        <input 
                            type="text"
                            name="address" 
                            id="address"
                            class="form-control"
                            value="{{ request('address') }}"
                        >
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            Filter
                        </button>
                        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
            <tr>
                <td><strong>{{ $customer->name }}</strong></td>
                <td>{{ $customer->email ?? 'N/A' }}</td>
                <td>{{ $customer->phone }}</td>
                <td>
                    <form action="{{ route('customers.destroy', $customer) }}" method="POST">
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger d-none" onclick="return confirm('Delete customer?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
            @if(!count($customers))
            <tr>
                <td colspan="4" class="text-center">No customers found</td>
            </tr>
            @endif
        </tbody>
    </table>
    @if(count($customers))
    <div class="mt-3">{{ $customers->links() }}</div>
    @endif
</div>
@endsection