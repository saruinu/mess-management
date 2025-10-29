<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;



Route::get('/', function () {
    return redirect()->route(route: 'login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('mess', MessController::class);
    Route::resource('kamar', KamarController::class);
    Route::resource('penghuni', PenghuniController::class);
});

Route::get('/penghuni/export/{format}', [PenghuniController::class, 'export'])->name('penghuni.export');

require __DIR__.'/auth.php';
