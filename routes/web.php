<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::view('/profile', 'profile.account')->name('profile.edit');
    Route::get('/profile/settings', [ProfileController::class, 'edit'])->name('profile.settings');
    Route::get('/profile/receipts', [ReceiptController::class, 'index'])->name('profile.receipts');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/profile/receipt-details', [ProfileController::class, 'updateReceiptDetails'])
        ->name('profile.receipt-details.update');

    Route::get('/profile/receipts/{receipt}/download', [ReceiptController::class, 'download'])
        ->whereNumber('receipt')
        ->name('profile.receipts.download');
});

require __DIR__.'/auth.php';
