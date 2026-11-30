<?php

// NIM: 252410102013
// Nama: Darrell Bima Nusantara Perkasa
// Project: GarudaHub PWEB

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\GarudaHubController;

Route::pattern('project', '[0-9]+');
Route::pattern('bid', '[0-9]+');
Route::pattern('developer', '[0-9]+');

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [GarudaHubController::class, 'dashboard'])->name('dashboard');

    Route::get('/projects', [GarudaHubController::class, 'projects'])->name('projects.index');
    Route::get('/projects/create', [GarudaHubController::class, 'createProject'])->name('projects.create');
    Route::post('/projects', [GarudaHubController::class, 'storeProject'])->name('projects.store');
    Route::get('/projects/{project}', [GarudaHubController::class, 'showProject'])->name('projects.show');

    Route::post('/projects/{project}/bids', [GarudaHubController::class, 'storeBid'])->name('bids.store.web');
    Route::post('/bids/{bid}/winner', [GarudaHubController::class, 'pickWinner'])->name('bids.winner');
    Route::post('/bids/{bid}/rating', [GarudaHubController::class, 'storeRating'])->name('ratings.store.web');

    // API endpoints yang sudah ada
    Route::prefix('api')->group(function () {
        Route::apiResource('projects', ProjectController::class);
        Route::apiResource('bids', BidController::class);
        Route::post('/bids/{bid}/pick-winner', [BidController::class, 'pickWinner']);
        Route::post('/bids/{bid}/rating', [RatingController::class, 'store']);
        Route::get('/developers/{developer}/ratings', [RatingController::class, 'developerRatings']);
    });
});
