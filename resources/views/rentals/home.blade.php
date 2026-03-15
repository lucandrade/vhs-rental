@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Rentals Due Today</h3>
</div>

@include('rentals.list', ['rentals' => $rentalsDueToday])

<br />
<div class="d-flex justify-content-between mb-3">
    <h3>Overdue Rentals</h3>
</div>

@include('rentals.list', ['rentals' => $rentalsDue])

@endsection
