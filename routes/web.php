<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Pelatih\DashboardController as PelatihDashboardController;
use App\Http\Controllers\PelatihController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\JadwalController;

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Route pelatih
Route::middleware(['auth', 'role:pelatih'])->group(function () {

    Route::get('/pelatih/dashboard', [PelatihDashboardController::class, 'index'])
        ->name('pelatih.dashboard');

    Route::resource('nilai', NilaiController::class);

});

// Route admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');
   
    Route::resource('pelatih', PelatihController::class);
    Route::resource('kelas', KelasController::class)
    ->parameters([
        'kelas' => 'kelas',
    ]);
    Route::resource('siswa', SiswaController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::get('/admin/nilai', [NilaiController::class, 'adminIndex'])
    ->name('admin.nilai.index');
    });