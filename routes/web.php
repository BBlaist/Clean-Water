<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RecapController;
use App\Http\Controllers\ReceiptController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Home / landing page
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function (Request $request): RedirectResponse {
    return redirect()->route('profile.edit', $request->query());
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::view('/customer-support', 'customer-support')
        ->can('access-customer-support')
        ->name('customer-support.index');

    Route::prefix('admin')->name('admin.')->middleware('can:access-admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::patch('/users/{user}', [AdminController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'account'])->name('profile.edit');
    Route::patch('/profile/subscriptions/{subscription}/cancel', [ProfileController::class, 'cancelSubscription'])
        ->whereNumber('subscription')->name('profile.subscriptions.cancel');
    Route::get('/profile/settings', [ProfileController::class, 'edit'])->name('profile.settings');
    Route::get('/profile/receipts', [ReceiptController::class, 'index'])->name('profile.receipts');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/profile/receipt-details', [ProfileController::class, 'updateReceiptDetails'])
        ->name('profile.receipt-details.update');

    Route::get('/profile/receipts/{receipt}/download', [ReceiptController::class, 'download'])
        ->whereNumber('receipt')
        ->name('profile.receipts.download');

    Route::get('/year-overview', [RecapController::class, 'index'])->name('year-overview');
});

Route::post('/donations', [DonationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('donation.store');

Route::get('/year-overview', [DonationController::class, 'yearOverview'])
    ->middleware('auth')
    ->name('year-overview');

Route::get('/projects', [ProjectController::class, 'index'])
    ->name('projects');

Route::middleware('auth')->group(function () {
    Route::get('/projects/create', [ProjectController::class, 'create'])
        ->name('projects.create');

    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    Route::get('/projects/{id}/edit', [ProjectController::class, 'edit'])
        ->name('projects.edit');

    Route::put('/projects/{id}', [ProjectController::class, 'update'])
        ->name('projects.update');

    Route::delete('/projects/{id}', [ProjectController::class, 'destroy'])
        ->name('projects.destroy');
});
require __DIR__.'/auth.php';
