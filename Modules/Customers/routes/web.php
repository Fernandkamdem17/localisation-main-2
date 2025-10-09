<?php

use Illuminate\Support\Facades\Route;
use Modules\Customers\Http\Controllers\CustomersController;
use Modules\Customers\Http\Controllers\RegisteredCustomerController;
use Modules\Customers\Http\Controllers\VerificationEmailCodeController;

Route::middleware(['auth', 'verified.actor'])->group(function () {
    Route::patch('/customers/restore/{customer}', [CustomersController::class, 'restore'])->name('customers.restore');
    Route::resource('customers', CustomersController::class)->names('customers');
});


//Route pour inscription
Route::prefix('customer')->group(function () {
    Route::get('/register', [RegisteredCustomerController::class, 'index'])->name('register');
    Route::post('/register', [RegisteredCustomerController::class, 'store'])->name('register');
});

Route::middleware(['auth'])->group(function () {
    // Affiche le formulaire de saisie du code
    Route::get('/verify-code', [VerificationEmailCodeController::class, 'show'])->name('verification.code.notice');

    // Vérifie le code saisi
    Route::post('/verify-code', [VerificationEmailCodeController::class, 'verify'])->name('customer.code.verify');

    // Renvoyer un nouveau code
    Route::post('/verify-code/resend', [RegisteredCustomerController::class, 'resend'])->name('verification.code.resend');
});

Route::middleware(['auth', 'verified.customer'])->group(function () {
    Route::get('/mydashboard', [CustomersController::class, 'show_dashboard'])->name('customer.dashboard');
    Route::get('/myprofile/{customer:slug}', [CustomersController::class, 'show_profile'])->name('customer.profile');
    Route::put('/myprofile/edit/{customer}', [CustomersController::class, 'edit_profile'])->name('customer.update.profile');
});
