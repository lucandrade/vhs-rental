<?php

namespace App\Http\Controllers;

use App\Services\RentalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function __construct(
        private readonly RentalService $rentalService,
    ) {}

    public function index(Request $request)
    {
        $rentalsDueToday = [];
        $rentalsDue = [];

        try {
            $rentalsDueToday = $this->rentalService->listDueToday();
            $rentalsDue = $this->rentalService->listDue();
        } catch (\Throwable $e) {
            Log::error('Error fetching rentals home', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);

            $request->session()->now('error', 'Error loading rental data');
        }

        return view('rentals.home', compact('rentalsDueToday', 'rentalsDue'));
    }
}
