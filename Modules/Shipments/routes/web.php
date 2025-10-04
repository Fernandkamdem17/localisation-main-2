<?php

use Illuminate\Support\Facades\Route;
use Modules\Shipments\Http\Controllers\ShipmentsController;

Route::middleware(['auth', 'verified.actor'])->group(function () {
    Route::resource('shipments', ShipmentsController::class)->names('shipments');
});
Route::middleware(['auth', 'verified.customer'])->group(function () {
    Route::get('my-shipments', [ShipmentsController::class, 'myShipments'])->name('myShipments');
});
