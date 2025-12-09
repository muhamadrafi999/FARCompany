<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\LamaranController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/signup', function () {
    return view('auth.signup');
})->name('signup');

Route::post('/signup', [UserController::class, 'register'])->name('signup.register');
Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/lamar', [LamaranController::class, 'create'])->name('lamar.create');
Route::post('/lamar/store', [LamaranController::class, 'store'])->name('lamar.store');

Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function() {
    Route::get('/dashboard', function() {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::get('/dashboard/chart', [DashboardController::class, 'dataChart'])->name('dashboard.chart');
    
    Route::prefix('departemen')->name('departemen.')->group(function () {
        Route::get('/', [DepartemenController::class, 'index'])->name('index');
        Route::get('/create', [DepartemenController::class, 'create'])->name('create');
        Route::post('/store', [DepartemenController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [DepartemenController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [DepartemenController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [DepartemenController::class, 'destroy'])->name('delete');
        Route::get('/export', [DepartemenController::class, 'exportExcel'])->name('export');
        Route::get('/export/pdf', [DepartemenController::class, 'exportPdf'])->name('exportPdf');
        Route::get('/trash', [DepartemenController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [DepartemenController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [DepartemenController::class, 'deletePermanent'])->name('delete_permanent');
    });

    Route::prefix('perusahaan')->name('perusahaan.')->group(function () {
        Route::get('/', [PerusahaanController::class, 'index'])->name('index');
        Route::get('/create', [PerusahaanController::class, 'create'])->name('create');
        Route::post('/store', [PerusahaanController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PerusahaanController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PerusahaanController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PerusahaanController::class, 'destroy'])->name('delete');
        Route::get('/export', [PerusahaanController::class, 'exportExcel'])->name('export');
        Route::get('/export/pdf', [PerusahaanController::class, 'exportPdf'])->name('exportPdf');
        Route::get('/trash', [PerusahaanController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PerusahaanController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [PerusahaanController::class, 'deletePermanent'])->name('delete_permanent');
    });

    Route::prefix('pegawai')->name('pegawai.')->group(function () {
        Route::get('/', [PegawaiController::class, 'index'])->name('index');
        Route::get('/create', [PegawaiController::class, 'create'])->name('create');
        Route::post('/store', [PegawaiController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PegawaiController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PegawaiController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PegawaiController::class, 'destroy'])->name('delete');
        Route::get('/export', [PegawaiController::class, 'exportExcel'])->name('export');
        Route::get('/export/pdf', [PegawaiController::class, 'exportPdf'])->name('exportPdf');
        Route::get('/trash', [PegawaiController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PegawaiController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [PegawaiController::class, 'deletePermanent'])->name('deletePermanent');
    });

    Route::prefix('wawancara')->name('wawancara.')->group(function () {
        Route::get('/', [LamaranController::class, 'index'])->name('index');
        Route::delete('/delete/{id}', [LamaranController::class, 'destroy'])->name('delete');
        Route::get('/trash', [LamaranController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [LamaranController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [LamaranController::class, 'deletePermanent'])->name('deletePermanent');
    });
});
