
<?php

use App\Http\Controllers\LowonganController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/bisnis', [PageController::class, 'bisnis'])->name('bisnis');

Route::get('/keberlanjutan', [LowonganController::class, 'index'])->name('keberlanjutan');
Route::get('/lamar/{lowongan}', [LowonganController::class, 'show'])->name('lamar.show');
Route::post('/lamar/{lowongan}', [LowonganController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('lamar.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/setup', [AdminController::class, 'setup'])->name('setup');
    Route::post('/setup', [AdminController::class, 'createAdmin'])->name('setup.store');

    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::middleware(AdminAuth::class)->group(function () {
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/lowongan', [AdminController::class, 'lowongan'])->name('lowongan');
        Route::get('/lowongan/tambah', [AdminController::class, 'form'])->name('lowongan.create');
        Route::post('/lowongan', [AdminController::class, 'save'])->name('lowongan.store');
        Route::get('/lowongan/{lowongan}/edit', [AdminController::class, 'form'])->name('lowongan.edit');
        Route::put('/lowongan/{lowongan}', [AdminController::class, 'save'])->name('lowongan.update');
        Route::patch('/lowongan/{lowongan}/status', [AdminController::class, 'toggle'])->name('lowongan.toggle');
        Route::delete('/lowongan/{lowongan}', [AdminController::class, 'deleteLowongan'])->name('lowongan.delete');

        Route::get('/lamaran', [AdminController::class, 'lamaran'])->name('lamaran');
        Route::delete('/lamaran/{lamaran}', [AdminController::class, 'deleteLamaran'])->name('lamaran.delete');

        Route::get('/profil', [AdminController::class, 'profile'])->name('profil');
        Route::post('/profil', [AdminController::class, 'updateProfile'])->name('profil.update');
    });
});
