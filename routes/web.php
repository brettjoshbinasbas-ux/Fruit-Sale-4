<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FruitController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    // redirect dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // resource
    Route::resource('fruits',FruitController::class);

    // reports
    Route::get('/reports/report', [DashboardController::class, 'report'])->name('reports.report');
    Route::get('/reports/exportPdf', [DashboardController::class, 'exportPdf'])->name('reports.exportPdf');
    Route::get('/reports/exportCsv', [DashboardController::class, 'exportCsv'])->name('reports.exportCsv');

    // 
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
