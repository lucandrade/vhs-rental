@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Rentals</h2>
        <a href="{{ route('rentals.create') }}" class="btn btn-primary">+ New Rental</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('rentals.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label for="from_date" class="form-label">From Date</label>
                        <input 
                            type="date" 
                            name="from_date" 
                            id="from_date"
                            class="form-control"
                            value="{{ request('from_date') }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="to_date" class="form-label">To Date</label>
                        <input 
                            type="date" 
                            name="to_date" 
                            id="to_date"
                            class="form-control"
                            value="{{ request('to_date') }}"
                        >
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            Filter
                        </button>

                        <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    @include('rentals.list')

    @if($rentals)
    {{ $rentals->links() }}
    @endif
</div>

@endsection
