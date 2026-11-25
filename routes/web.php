
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\SimulationController;

// Shecurity landing page
Route::view('/', 'landing')->name('landing');

// Shecurity account pages
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->name('register.store');

// Simulation pages
Route::get('/inbox', [SimulationController::class, 'inbox'])
    ->name('inbox');

Route::view('/simulation', 'simulation')
    ->name('simulation');

Route::view('/mailbox-offer', 'mailbox-offer')->name('mailbox-offer');

// Record simulation activity
Route::post('/simulation/email-opened', [SimulationController::class, 'openEmail'])
    ->name('simulation.email-opened');

Route::post('/simulation/link-clicked', [SimulationController::class, 'clickLink'])
    ->name('simulation.link-clicked');

Route::post('/simulation/submit', [SimulationController::class, 'submitSimulation'])
    ->name('simulation.submit');

// Admin-only awareness results page
Route::get('/simulation/results', [SimulationController::class, 'results'])
    ->middleware(['auth', 'admin'])
    ->name('simulation.results');

Route::view('/security-check', 'security-check')
    ->name('security-check');
