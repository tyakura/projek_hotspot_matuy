<?php

use App\Http\Controllers\ActiveSessionController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HotspotAccountController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Halaman depan: pengarah ke login admin.
Route::get('/', fn () => redirect()->route('login'))->name('home');

// Autentikasi administrator (terpisah dari captive portal).
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area administrator.
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/sessions', [ActiveSessionController::class, 'index'])->name('sessions.index');
    Route::post('/sessions/{id}/disconnect', [ActiveSessionController::class, 'disconnect'])->name('sessions.disconnect');

    Route::get('/accounts', [HotspotAccountController::class, 'index'])->name('accounts.index');
    Route::get('/accounts/create', [HotspotAccountController::class, 'create'])->name('accounts.create');
    Route::post('/accounts', [HotspotAccountController::class, 'store'])->name('accounts.store');
    Route::get('/accounts/{username}/edit', [HotspotAccountController::class, 'edit'])->name('accounts.edit');
    Route::put('/accounts/{username}', [HotspotAccountController::class, 'update'])->name('accounts.update');
    Route::delete('/accounts/{username}', [HotspotAccountController::class, 'destroy'])->name('accounts.destroy');

    Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');

    // Manajemen akun administrator — hanya admin terautentikasi yang bisa akses.
    Route::get('/admins', [AdminUserController::class, 'index'])->name('admin-users.index');
    Route::get('/admins/create', [AdminUserController::class, 'create'])->name('admin-users.create');
    Route::post('/admins', [AdminUserController::class, 'store'])->name('admin-users.store');
    Route::delete('/admins/{adminUser}', [AdminUserController::class, 'destroy'])->name('admin-users.destroy');
});

// Captive portal pengguna hotspot (pratinjau desain — login asli ada di router).

// Captive portal pengguna hotspot.
Route::get('/hotspot/login', [PortalController::class, 'showLogin'])
    ->name('portal.login');

Route::post('/hotspot/login', [PortalController::class, 'login'])
    ->name('portal.login.submit');

Route::get('/hotspot/status', [PortalController::class, 'status'])
    ->name('portal.status');

Route::post('/hotspot/logout', [PortalController::class, 'logout'])
    ->name('portal.logout');

// Alias lama tetap berjalan.
Route::get('/portal', [PortalController::class, 'showLogin'])
    ->name('portal.preview');

Route::post('/portal/login', [PortalController::class, 'login'])
    ->name('portal.preview.submit');

Route::get('/portal/status', [PortalController::class, 'status'])
    ->name('portal.status.preview');