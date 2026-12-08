<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KinerjaIndividuController;
use App\Http\Controllers\KinerjaRuanganController;
use App\Http\Controllers\ManajemenUserController;
use App\Http\Controllers\MasterData\PegawaiController;
use App\Http\Controllers\MasterData\RuanganController;
use App\Http\Controllers\MasterData\TimController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'createLinkRequest'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'createResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('can:manage-users')->prefix('manajemen-user')->name('manajemen-user.')->group(function (): void {
        Route::get('/', [ManajemenUserController::class, 'index'])->name('index');
        Route::get('/create', [ManajemenUserController::class, 'create'])->name('create');
        Route::post('/', [ManajemenUserController::class, 'store'])->name('store');
    });

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kinerja/individu', [KinerjaIndividuController::class, 'index'])->name('individu.index');
    Route::get('/kinerja/individu/create', [KinerjaIndividuController::class, 'create'])->name('individu.create');
    Route::post('/kinerja/individu', [KinerjaIndividuController::class, 'store'])->name('individu.store');
    Route::get('/kinerja/ruangan', [KinerjaRuanganController::class, 'index'])->name('ruangan.index');
    Route::get('/kinerja/ruangan/create', [KinerjaRuanganController::class, 'create'])->name('ruangan.create');
    Route::post('/kinerja/ruangan', [KinerjaRuanganController::class, 'store'])->name('ruangan.store');
    Route::get('/master-data/pegawai', [PegawaiController::class, 'index'])->name('master-data.pegawai.index');
    Route::get('/master-data/pegawai/create', [PegawaiController::class, 'create'])->name('master-data.pegawai.create');
    Route::post('/master-data/pegawai', [PegawaiController::class, 'store'])->name('master-data.pegawai.store');
    Route::get('/master-data/pegawai/{pegawai}/edit', [PegawaiController::class, 'edit'])->name('master-data.pegawai.edit');
    Route::put('/master-data/pegawai/{pegawai}', [PegawaiController::class, 'update'])->name('master-data.pegawai.update');
    Route::delete('/master-data/pegawai/{pegawai}', [PegawaiController::class, 'destroy'])->name('master-data.pegawai.destroy');
    Route::get('/master-data/ruangan', [RuanganController::class, 'index'])->name('master-data.ruangan.index');
    Route::get('/master-data/tim', [TimController::class, 'index'])->name('master-data.tim.index');

    Route::middleware('can:manage-ruangan-tim')->group(function (): void {
        Route::get('/master-data/ruangan/create', [RuanganController::class, 'create'])->name('master-data.ruangan.create');
        Route::post('/master-data/ruangan', [RuanganController::class, 'store'])->name('master-data.ruangan.store');
        Route::get('/master-data/ruangan/{ruangan}/edit', [RuanganController::class, 'edit'])->name('master-data.ruangan.edit');
        Route::put('/master-data/ruangan/{ruangan}', [RuanganController::class, 'update'])->name('master-data.ruangan.update');
        Route::delete('/master-data/ruangan/{ruangan}', [RuanganController::class, 'destroy'])->name('master-data.ruangan.destroy');

        Route::get('/master-data/tim/create', [TimController::class, 'create'])->name('master-data.tim.create');
        Route::post('/master-data/tim', [TimController::class, 'store'])->name('master-data.tim.store');
        Route::get('/master-data/tim/{tim}/edit', [TimController::class, 'edit'])->name('master-data.tim.edit');
        Route::put('/master-data/tim/{tim}', [TimController::class, 'update'])->name('master-data.tim.update');
        Route::delete('/master-data/tim/{tim}', [TimController::class, 'destroy'])->name('master-data.tim.destroy');
    });
});
