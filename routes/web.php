<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\SurveiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =====================
// Beranda
// =====================
Route::get('/', function () {
    return view('home');
});

// =====================
// Pengaduan
// =====================
Route::get('/pengaduan/create', [PengaduanController::class, 'create']);
Route::post('/pengaduan', [PengaduanController::class, 'store']);

// =====================
// Lacak Pengaduan
// =====================
Route::get('/lacak', [PengaduanController::class, 'lacak']);

// =====================
// Survei
// =====================
Route::get('/survei', [SurveiController::class, 'create']);
Route::post('/survei', [SurveiController::class, 'store']);