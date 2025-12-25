<?php

use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RefuelController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\FuelTypeController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('vehicles', VehicleController::class)->middleware('auth');
Route::resource('fuel-types', FuelTypeController::class)->middleware('auth');

// Semua yang butuh login
Route::middleware('auth')->group(function () {
    // Setelah login, dashboard langsung redirect ke refuels
    Route::get('/dashboard', function () {
        return redirect()->route('refuels.index');
    })->name('dashboard');

    // Profile (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Refuel
    Route::get('/refuels', [RefuelController::class, 'index'])->name('refuels.index');
    Route::get('/refuels/create', [RefuelController::class, 'create'])->name('refuels.create');
    Route::post('/refuels', [RefuelController::class, 'store'])->name('refuels.store');

    // 👇 Route OCR struk (dipanggil dari JS di form create)
    Route::post('/refuels/ocr', [RefuelController::class, 'ocr'])->name('refuels.ocr');
});

Route::get('auth/google', [GoogleAuthController::class,'redirect'])->name('google_auth');
Route::get('auth/google/callback',[GoogleAuthController::class, 'callbackGoogle'])->name('google.callback');
Route::get('auth/google/call-back',[GoogleAuthController::class, 'callbackGoogle']); // Fallback untuk kompatibilitas

require __DIR__.'/auth.php';
