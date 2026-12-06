<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(Auth::check() ? 'dashboard' : 'login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', Login::class)->name('login');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::middleware('role:superadmin')->group(function (): void {
        Route::view('/users', 'superadmin.user.index')->name('superadmin.user.index');
    });

    Route::middleware('role:superadmin,admin')->group(function (): void {
        Route::view('/categories', 'superadmin.kategori.index')->name('superadmin.kategori.index');
        Route::view('/items', 'superadmin.barang.index')->name('superadmin.barang.index');
    });
});
