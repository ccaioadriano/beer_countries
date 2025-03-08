<?php

use App\Http\Controllers\CountryController;
use App\Http\Controllers\ExportCountryHistoryController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::group([
    'middleware' => 'auth',
    'prefix' => 'countries',
], function () {
    Route::get('/', [CountryController::class, 'index']);
    Route::get('/export', [CountryController::class, 'export']);
});

Route::middleware(['auth'])->get('/history',[ExportCountryHistoryController::class, 'index']);

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
