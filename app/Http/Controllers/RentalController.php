<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Movie;
use App\Models\Customer;
use App\Services\CustomerService;
use App\Services\MovieService;
use App\Services\RentalService;
use App\ValueObjects\RentalSearch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RentalController extends Controller
{
    public function __construct(
        private readonly RentalService $rentalService,
        private readonly MovieService $movieService,
        private readonly CustomerService $customerService,
    ) {}

    public function index(Request $request)
    {
        $rentals = [];

        try {
            $rentals = $this->rentalService->search(
                new RentalSearch(
                    $request->has('from_date') ? new \DateTime($request->get('from_date')) : null,
                    $request->has('to_date') ? new \DateTime($request->get('to_date')) : null,
                )
            );
        } catch (\Throwable $e) {
            Log::error('Error fetching rentals', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
        }

        return view('rentals.index', compact('rentals'));
    }

    public function create(Request $request)
    {
        $customers = [];
        $movies = [];
        $selectedCustomer = [];
        $selectedMovies = [];

        try {
            $customers = $this->customerService->listAll();
            $movies = $this->movieService->listAvailable();

            if ($customerParam = $request->get('customer')) {
                $selectedCustomer = $this->customerService->get(intval($customerParam));
            }

            if ($moviesParam = $request->get('movies')) {
                $selectedMovies = $movies->filter(fn ($movie) => in_array($movie->id, $moviesParam));
            }
        } catch (\Throwable $e) {
            Log::error('Error loading rental form options', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
        }

        return view('rentals.create', compact('customers', 'selectedCustomer', 'movies', 'selectedMovies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'rented_at' => 'required|date',
            'due_date' => 'required|date|after_or_equal:rented_at',
            'items' => 'required|array|min:1',
            'items.*.movie_id' => 'required|exists:movies,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            $rental = $this->rentalService->processRental($validated);
            
            return redirect()->route('rentals.show', $rental)
                ->with('success', 'Rental processed successfully.');
                
        } catch (\Throwable $e) {
            Log::error('Error processing new rental', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
            return back()->withInput()->with('error', 'Error processing rental');
        }
    }

    public function show(Rental $rental)
    {
        $rental->load(['customer', 'items.movie']);
        return view('rentals.show', compact('rental'));
    }

    public function markAsReturned(Rental $rental)
    {
        try {
            $this->rentalService->returnRental($rental);

            return back()->with('success', 'Movies returned and stock updated.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Rental $rental)
    {
        $this->rentalService->deleteRental($rental);

        return redirect()->route('rentals.index')
            ->with('success', 'Rental record deleted.');
    }
}
