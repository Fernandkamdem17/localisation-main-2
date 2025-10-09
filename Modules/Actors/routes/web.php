<?php

use Illuminate\Support\Facades\Route;
use Modules\Actors\Http\Controllers\ActorEmailCodeController;
use Modules\Actors\Http\Controllers\ActorsController;
use Modules\Customers\Http\Controllers\RegisteredCustomerController;

Route::middleware(['auth', 'verified.actor'])->group(function () {
    Route::patch('/actors/restore/{actor}', [ActorsController::class, 'restore'])->name('actors.restore');
    Route::get('/actors/myattributions/', [ActorsController::class, 'show_attributions_list'])->name('actors.show_attributions_list');
    Route::resource('actors', ActorsController::class)->names('actors');
    Route::get('/dasboard', [ActorsController::class, 'show_dashboard'])->name('actors.dashboard');
});


Route::middleware(['auth'])->group(function () {
    // Affiche le formulaire de saisie du code
    Route::get('/actor-verify-code', [ActorEmailCodeController::class, 'show'])->name('actor.code.notice');

    // Vérifie le code saisi
    Route::post('/actor-verify-code', [ActorEmailCodeController::class, 'verify'])->name('actor.code.verify');

    // Renvoyer un nouveau code
    Route::post('/actor-verify-code/resend', [ActorEmailCodeController::class, 'resend'])->name('actor.code.resend');
});
