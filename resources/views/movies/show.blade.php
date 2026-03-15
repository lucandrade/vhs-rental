@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            @if($movie->poster_url)
                <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="img-fluid rounded shadow">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center rounded shadow" style="height: 450px;">
                    <span class="text-muted">No Poster Available</span>
                </div>
            @endif
        </div>

        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="display-5 fw-bold">{{ $movie->title }}</h1>
                <a href="{{ route('movies.index') }}" class="btn btn-secondary">Back To Movies</a>
            </div>
            <p class="text-muted fs-4">{{ $movie->year }}</p>

            <div class="mb-4">
                @foreach($movie->genres as $genre)
                    <span class="badge bg-secondary me-1">{{ $genre->name }}</span>
                @endforeach
            </div>

            <h4 class="mb-3">Overview</h4>
            <p class="lead">{{ $movie->overview }}</p>

            <div class="card mt-4 border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="fs-5">Daily Rate:</span>
                            <strong class="fs-4 text-primary">${{ number_format($movie->daily_rate, 2) }}</strong>
                        </div>
                        <div>
                            @if($movie->stock > 0)
                                <span class="badge bg-success fs-6">{{ $movie->stock }} in stock</span>
                            @else
                                <span class="badge bg-danger fs-6">Out of stock</span>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('rentals.create', ['movies' => [$movie->id]]) }}" class="btn btn-primary btn-lg w-100 {{ $movie->stock < 1 ? 'disabled' : '' }}">
                        Rent VHS
                    </a>
                </div>
            </div>

            <div class="mt-3">
                <h4 class="mb-3">Rentals Due</h4>
                @include('rentals.list')
            </div>
            
        </div>
    </div>
</div>
@endsection
