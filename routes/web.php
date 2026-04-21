<?php

use App\Http\Controllers\ContentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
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
    Route::get('/generate', [ContentController::class, 'index'])->name('content.generate.index');
    Route::post('/generate', [ContentController::class, 'generate'])->name('content.generate.store');
    Route::get('/history', [ContentController::class, 'history'])->name('content.history.index');
    Route::delete('/history/{contentHistory}', [ContentController::class, 'destroy'])->name('content.history.destroy');
    Route::get('/history/{contentHistory}/export', [ContentController::class, 'export'])->name('content.history.export');
});

require __DIR__ . '/auth.php';
