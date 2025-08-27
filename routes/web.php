<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrdersController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/orders', [OrdersController::class,'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrdersController::class,'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [OrdersController::class,'updateStatus'])->name('orders.updateStatus');
    Route::post('/orders', [OrdersController::class,'store'])->name('orders.store');
});


require __DIR__.'/auth.php';
