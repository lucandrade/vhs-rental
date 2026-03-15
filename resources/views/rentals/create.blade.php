@extends('layouts.app')

@section('content')
<h2>Process New Rental</h2>

<div class="card mt-3">
    <div class="card-body">
        <form action="{{ route('rentals.store') }}" method="POST" id="rentalForm">
            @csrf
            @php
            $currentCustomerId = $selectedCustomer?->id ?? old('customer_id')
            @endphp
            
            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">Customer *</label>
                    <select name="customer_id" class="form-select" required>
                        <option value="">Select Customer...</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ $currentCustomerId == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Rented At *</label>
                    <input type="date" name="rented_at" class="form-control" value="{{ old('rented_at', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Due Date *</label>
                    <input type="date" name="due_date" class="form-control" value="{{ old('due_date', date('Y-m-d', strtotime('+3 days'))) }}" required>
                </div>
            </div>

            <h5 class="border-bottom pb-2">Movies</h5>
            <div id="movie-lines">
                <div class="row mb-2 movie-line">
                    <div class="col-md-8">
                        <select name="items[0][movie_id]" class="form-select" required>
                            <option value="">Select Movie...</option>
                            @foreach($movies as $movie)
                                <option value="{{ $movie->id }}">{{ $movie->title }} (${{ $movie->daily_rate }}/day)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="items[0][quantity]" class="form-control" placeholder="Qty" value="1" min="1" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-line" disabled>&times;</button>
                    </div>
                </div>
                @foreach($selectedMovies as $selectedMovie)
                <div class="row mb-2 movie-line">
                    <div class="col-md-8">
                        <select name="items[{{ $loop->index + 1 }}][movie_id]" class="form-select" required>
                            <option value="">Select Movie...</option>
                            @foreach($movies as $movie)
                                <option value="{{ $movie->id }}" {{ $selectedMovie->id == $movie->id ? 'selected' : '' }}>{{ $movie->title }} (${{ $movie->daily_rate }}/day)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="items[{{ $loop->index + 1 }}][quantity]" class="form-control" placeholder="Qty" value="1" min="1" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-line" disabled>&times;</button>
                    </div>
                </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-sm btn-outline-primary mb-4" id="addLineBtn">+ Add Another Movie</button>

            <div class="d-flex justify-content-between">
                <a href="{{ route('rentals.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-success">Complete Rental</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let lineCount = 1;
        const container = document.getElementById('movie-lines');
        const template = container.querySelector('.movie-line').cloneNode(true);
        
        document.getElementById('addLineBtn').addEventListener('click', function() {
            const newLine = template.cloneNode(true);
            
            // Update the name attributes to have the correct index for Laravel array validation
            newLine.querySelector('select').name = `items[${lineCount}][movie_id]`;
            newLine.querySelector('select').value = "";
            newLine.querySelector('input').name = `items[${lineCount}][quantity]`;
            newLine.querySelector('input').value = "1";
            
            // Enable the remove button
            const removeBtn = newLine.querySelector('.remove-line');
            removeBtn.disabled = false;
            removeBtn.addEventListener('click', function() {
                newLine.remove();
            });

            container.appendChild(newLine);
            lineCount++;
        });
    });
</script>
@endsection