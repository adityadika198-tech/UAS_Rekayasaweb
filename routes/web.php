<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KendaraanParkirController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::get('/about', function () {
    return view('about');
})->name('about');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'kirim']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/kendaraan-parkir/export-pdf', [KendaraanParkirController::class, 'exportPdf'])->name('kendaraan.exportPdf');
    Route::resource('kendaraan-parkir', KendaraanParkirController::class)->parameters([
        'kendaraan-parkir' => 'kendaraan',
    ])->names('kendaraan');
});
