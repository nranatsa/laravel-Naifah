<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Bisa diakses tanpa login)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [HomeController::class, 'index']);
Route::post('question/store', [QuestionController::class, 'store'])->name('question.store');

// Autentikasi (Login & Logout)
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Halaman Admin (Wajib Login menggunakan middleware checkislogin)
Route::group(['middleware' => ['checkislogin']], function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home-question-respon', [QuestionController::class, 'respon']);

    Route::get('/admin/biodata', [BiodataController::class, 'index'])->name('biodata.index');
    Route::get('/admin/biodata/create', [BiodataController::class, 'create'])->name('biodata.create');
    Route::post('/admin/biodata', [BiodataController::class, 'store'])->name('biodata.store');
    Route::get('/admin/biodata/{id}/edit', [BiodataController::class, 'edit'])->name('biodata.edit');
    Route::put('/admin/biodata/{id}', [BiodataController::class, 'update'])->name('biodata.update');
    Route::delete('/admin/biodata/{id}', [BiodataController::class, 'destroy'])->name('biodata.destroy');

    // Hanya Super Admin yang dapat mengelola data User
    Route::middleware(['checkrole:Super Admin'])->group(function () {
        Route::resource('user', UserController::class);
    });

    // Super Admin dan Mitra yang dapat mengakses data Pelanggan
    Route::middleware(['checkrole:Super Admin,Mitra'])->group(function () {
        Route::resource('pelanggan', PelangganController::class);
    });
});
