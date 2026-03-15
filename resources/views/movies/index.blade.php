@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Movies</h2>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('movies.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="title" class="form-label">Title</label>
                        <input 
                            type="text" 
                            name="title" 
                            id="title"
                            class="form-control"
                            value="{{ request('title') }}"
                        >
                    </div>
                    <div class="col-md-3">
                        <label for="year" class="form-label">Year</label>
                        <input 
                            type="text" 
                            name="year" 
                            id="year"
                            class="form-control"
                            value="{{ request('year') }}"
                        >
                    </div>
                    <div class="col-md-3">
                        <label for="genre" class="form-label">Genre</label>
                        <select name="genre" class="form-select">
                            <option value="">Select Genre...</option>
                            @foreach($genres as $genre)
                                <option value="{{ $genre->id }}" {{ request('genre') == $genre->id ? 'selected' : '' }}>
                                    {{ $genre->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            Filter
                        </button>
                        <a href="{{ route('movies.index') }}" class="btn btn-outline-secondary">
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
                <th>#</th>
                <th>Title</th>
                <th>Year</th>
                <th>Genres</th>
                <th>Daily Rate</th>
                <th>Stock</th>
                <th>#</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movies as $movie)
            <tr>
                <td class="text-center">
                    <div class="position-relative d-block">
                        <span class="position-absolute bottom-0 left-0 badge bg-primary">#{{ $movie->id }}</span>
                        <img src="{{ $movie->poster_url }}" class="rounded" alt="{{ $movie->title }}" style="max-height: 60px">
                    </div>
                </td>
                <td>{{ $movie->title }}</td>
                <td>{{ $movie->year }}</td>
                <td>{{ $movie->formatGenres() }}</td>
                <td>{{ $movie->daily_rate }}</td>
                <td>{{ $movie->stock }}</td>
                <td><a href="{{ route('movies.show', $movie) }}" class="btn btn-sm btn-outline-primary">View</a></td>
            </tr>
            @endforeach
            @if(!count($movies))
            <tr>
                <td colspan="7" class="text-center">No movies found</td>
            </tr>
            @endif
        </tbody>
    </table>

    @if(count($movies))
    {{ $movies->links() }}
    @endif
</div>
@endsection
