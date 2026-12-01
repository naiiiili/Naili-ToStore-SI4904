
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EkspedisiController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::middleware('admin')->group(function () {
        Route::resource('ekspedisi', EkspedisiController::class);
    });

    Route::middleware('customer')->group(function () {
        Route::get('/customer/ekspedisi', [EkspedisiController::class, 'customerIndex'])
            ->name('customer.ekspedisi.list');

        Route::get('/customer/ekspedisi/{ekspedisi}', [EkspedisiController::class, 'customerShow'])
            ->name('customer.ekspedisi.show');
    });
});
