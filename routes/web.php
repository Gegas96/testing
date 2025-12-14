<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\PendaftarController;
use App\Http\Controllers\ReportController;
use App\Models\TransaksiPendaftar;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/auth/login', [AuthController::class, 'checkLogin'])->name('auth.login');
Route::get('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::get('/', function () {
    $getData = TransaksiPendaftar::with('lowongan')->get();
    return view('pendaftar.index', compact('getData'));
})->middleware('auth');

Route::resource('lowongan', LowonganController::class)->middleware('auth');
Route::get('lowongan-delete/{id}', [LowonganController::class, 'destroy'])->name('lowongan.delete-data')->middleware('auth');


Route::resource('pendaftar', PendaftarController::class)->middleware('auth');
Route::get('pendaftar-delete/{id}', [PendaftarController::class, 'destroy'])->name('lowongan.delete-data')->middleware('auth');
Route::get('pendaftar-approve/{id}', [PendaftarController::class, 'approve'])->name('pendaftar.approve')->middleware('auth');
Route::get('pendaftar-reject/{id}', [PendaftarController::class, 'reject'])->name('pendaftar.reject')->middleware('auth');

Route::get('report', [ReportController::class, 'index'])->name('report.index')->middleware('auth');
