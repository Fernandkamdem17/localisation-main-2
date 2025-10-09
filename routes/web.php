<?php

use App\Http\Controllers\ActorsShipmentsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified.actor'])->group(function () {
    Route::post('/actor-shipments', [ActorsShipmentsController::class, 'store'])->name('actor-shipments.create');
    Route::post('/shipments/historic', [ActorsShipmentsController::class, 'historic'])->name('actor-shipments.historic');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/tracking/{trackingNumber}', [TrackingController::class, 'show'])->name('tracking.show');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
