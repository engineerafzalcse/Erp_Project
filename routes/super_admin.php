<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardController;

// Route::middleware(['web', 'auth'])
//     ->prefix('super-admin')
//     ->name('superadmin.')
//     ->group(function () {

//         Route::get('/dashboard', [DashboardController::class, 'index'])
//             ->name('dashboard');

// });

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');