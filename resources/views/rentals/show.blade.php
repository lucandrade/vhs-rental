@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Rental #{{ $rental->id }} Details</h2>
    <div>
        @if(!$rental->returned_at)
            <form action="{{ route('rentals.return', $rental) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-success">Mark as Returned</button>
            </form>
        @endif
        <a href="{{ route('rentals.index') }}" class="btn btn-secondary">Back To Rentals</a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-dark text-white">Customer Info</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Name:</strong> {{ $rental->customer->name }}</li>
                <li class="list-group-item"><strong>Phone:</strong> {{ $rental->customer->phone }}</li>
                <li class="list-group-item"><strong>Email:</strong> {{ $rental->customer->email ?? 'N/A' }}</li>
            </ul>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white">Rental Info</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Rented:</strong> {{ \Carbon\Carbon::parse($rental->rented_at)->format('M d, Y') }}</li>
                <li class="list-group-item"><strong>Due:</strong> {{ \Carbon\Carbon::parse($rental->due_date)->format('M d, Y') }}</li>
                <li class="list-group-item"><strong>Returned:</strong> {{ $rental->returned_at ? \Carbon\Carbon::parse($rental->returned_at)->format('M d, Y') : 'Not Returned' }}</li>
                <li class="list-group-item bg-light"><strong>Total Paid:</strong> ${{ number_format($rental->total_price, 2) }}</li>
            </ul>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-dark text-white">Rented Tapes</div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Movie</th>
                            <th>Daily Rate</th>
                            <th>Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rental->items as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('movies.show', $item->movie) }}">{{ $item->movie->title }}</a>
                                </td>
                                <td>${{ number_format($item->daily_rate, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-4 text-end">
            <form action="{{ route('rentals.destroy', $rental) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record? This will adjust stock levels back to normal if not returned yet.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm d-none">Delete Record</button>
            </form>
        </div>
    </div>
</div>
@endsection
