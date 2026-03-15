<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');
    Route::patch('rentals/{rental}/return', [RentalController::class, 'markAsReturned'])->name('rentals.return');
    Route::resource('rentals', RentalController::class);

    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
    Route::get('/movie/{movie}', [MovieController::class, 'show'])->name('movies.show');

    Route::resource('customers', CustomerController::class);
    Route::post('/chatbot', [ChatbotController::class, 'prompt']);
    Route::post('/chatbot/call-function', [ChatbotController::class, 'callFunction']);
});
