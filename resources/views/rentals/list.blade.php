<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Rented At</th>
            <th>Due Date</th>
            <th>Total</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rentals as $rental)
        <tr>
            <td>{{ $rental->id }}</td>
            <td>{{ $rental->customer->name }}</td>
            <td>{{ $rental->rented_at }}</td>
            <td>{{ $rental->due_date }}</td>
            <td>${{ number_format($rental->total_price, 2) }}</td>
            <td>
                @if($rental->returned_at)
                    <span class="badge bg-success">Returned</span>
                @elseif($rental->due_date == today()->format('Y-m-d'))
                    <span class="badge bg-warning">Due Today</span>
                @elseif($rental->due_date < now())
                    <span class="badge bg-danger">Overdue</span>
                @else
                    <span class="badge bg-warning text-dark">Active</span>
                @endif
            </td>
            <td>
                <a href="{{ route('rentals.show', $rental) }}" class="btn btn-sm btn-outline-primary">View</a>
            </td>
        </tr>
        @endforeach
        @if(!count($rentals))
        <tr>
            <td colspan="7" class="text-center">No rentals found</td>
        </tr>
        @endif
    </tbody>
</table>
