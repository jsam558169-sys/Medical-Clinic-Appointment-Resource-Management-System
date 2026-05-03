<?php

use App\Http\Controllers\ProfileController; // <-- Added this
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\RoomController;

// Breeze Dashboard
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Wrap our clinic routes in the 'auth' middleware
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // --- BREEZE PROFILE ROUTES (These were missing) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // --------------------------------------------------

    // Clinic Management Routes
    Route::resource('patients', PatientController::class);
    Route::resource('doctors', DoctorController::class);
    Route::resource('inventories', InventoryController::class);
    Route::resource('appointments', AppointmentController::class);
    Route::resource('rooms', RoomController::class);

    Route::post('/appointments/{appointment}/consume', [AppointmentController::class, 'consumeResources'])
        ->name('appointments.consume');
});

// Breeze auth routes (login, register, etc.)
require __DIR__ . '/auth.php';
