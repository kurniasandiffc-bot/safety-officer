<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InspectionController;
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

    // Export Excel
    Route::get(
        '/inspections/export',
        [InspectionController::class, 'export']
    )->name('inspections.export');

    // Form Close Out
    Route::get(
        '/inspections/{inspection}/close-form',
        [InspectionController::class, 'closeForm']
    )->name('inspections.close.form');

    // Simpan Close Out
    Route::post(
        '/inspections/{inspection}/close-store',
        [InspectionController::class, 'closeStore']
    )->name('inspections.close.store');

    Route::patch(
        '/inspections/{inspection}/close',
        [InspectionController::class, 'close']
    )->name('inspections.close');

    Route::get(
    '/inspections/pdf',
    [InspectionController::class, 'pdf']
)->name('inspections.pdf');

    Route::resource('inspections', InspectionController::class);

});

require __DIR__.'/auth.php';