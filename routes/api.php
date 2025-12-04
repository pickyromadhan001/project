<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\KabupatenController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\DesaController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\FaktaSasaranDemografiController;
use App\Http\Controllers\FaktaKinerjaLayananController;
use App\Http\Controllers\GisController;

// ========================
// LOGIN PUBLIC
// ========================
Route::post('/login', [AuthController::class, 'login']);

// ========================
// ROUTE PROTECTED (WAJIB LOGIN)
// ========================
Route::middleware('auth:sanctum')->group(function () {

    // ========================
    // AUTH & USER
    // ========================
    Route::get('/me', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('user', UserController::class);


    // ========================
    // MASTER WILAYAH
    // ========================
    Route::apiResource('kabupaten', KabupatenController::class);
    Route::apiResource('kecamatan', KecamatanController::class);
    Route::apiResource('desa', DesaController::class);
    Route::apiResource('puskesmas', App\Http\Controllers\PuskesmasController::class);

    // Ambil desa berdasarkan kecamatan
    Route::get('/desa-by-kecamatan/{id}', [DesaController::class, 'byKecamatan']);


    // ========================
    // PERIODE / TAHUN
    // ========================
    Route::apiResource('periode', PeriodeController::class);


    // ========================
    // DATA STUNTING
    // ========================
    Route::apiResource('demografi', FaktaSasaranDemografiController::class);
    Route::apiResource('layanan', FaktaKinerjaLayananController::class);


    // ========================
    // GIS / PETA
    // ========================
    Route::get('/geojson', [GisController::class, 'geojson']);
});
