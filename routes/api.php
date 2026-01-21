<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PengaduanController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\GuruController;
use App\Http\Controllers\Api\SiswaController;
use App\Http\Controllers\Api\MasterDataController;
use App\Http\Controllers\Api\DashboardController;

// Auth routes (public - no prefix)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('auth:sanctum');

// Protected API routes
Route::middleware('auth:sanctum')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
Route::middleware('auth:sanctum')->group(function () {

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        
        // ===== PENGADUAN ROUTES =====
        
        // Siswa: Create & view own pengaduan
        Route::post('/pengaduan', [PengaduanController::class, 'store'])
            ->middleware('checkrole:siswa');
        Route::get('/pengaduan/siswa', [PengaduanController::class, 'indexSiswa'])
            ->middleware('checkrole:siswa');

        // Guru (Wali Kelas): View siswa's pengaduan & approve/reject
        Route::get('/pengaduan/guru', [PengaduanController::class, 'indexGuru'])
            ->middleware('checkrole:guru');
        Route::post('/pengaduan/{id}/approve', [PengaduanController::class, 'approve'])
            ->middleware('checkrole:guru');
        Route::post('/pengaduan/{id}/reject', [PengaduanController::class, 'reject'])
            ->middleware('checkrole:guru');

        // Kesiswaan: View approved pengaduan & handle
        Route::get('/pengaduan/kesiswaan', [PengaduanController::class, 'indexKesiswaan'])
            ->middleware('checkrole:kesiswaan');
        Route::post('/pengaduan/{id}/handle', [PengaduanController::class, 'handle'])
            ->middleware('checkrole:kesiswaan');
        Route::post('/pengaduan/{id}/complete', [PengaduanController::class, 'complete'])
            ->middleware('checkrole:kesiswaan');

        // Admin: View all pengaduan
        Route::get('/pengaduan/admin', [PengaduanController::class, 'indexAdmin'])
            ->middleware('checkrole:admin');

        // Common: Get detail pengaduan
        Route::get('/pengaduan/{id}', [PengaduanController::class, 'show']);

        // ===== CHAT ROUTES =====
        Route::get('/pengaduan/{pengaduanId}/chat', [ChatController::class, 'index']);
        Route::post('/pengaduan/{pengaduanId}/chat', [ChatController::class, 'store']);

        // ===== LAPORAN ROUTES =====
        Route::get('/laporan/bulanan', [LaporanController::class, 'bulanan'])
            ->middleware('checkrole:admin,kesiswaan');
        Route::get('/laporan/audit-log', [LaporanController::class, 'auditLog'])
            ->middleware('checkrole:admin');

        // ===== USER MANAGEMENT (ADMIN) =====
        Route::prefix('admin/user')->middleware('checkrole:admin')->group(function () {
            Route::get('/', [UserController::class, 'index']);
            Route::post('/', [UserController::class, 'store']);
            Route::put('/{id}', [UserController::class, 'update']);
            Route::delete('/{id}', [UserController::class, 'destroy']);
            Route::get('/roles', [UserController::class, 'getRoles']);
        });

        // ===== GURU MANAGEMENT (ADMIN) =====
        Route::prefix('admin/guru')->middleware('checkrole:admin')->group(function () {
            Route::get('/', [GuruController::class, 'index']);
            Route::post('/', [GuruController::class, 'store']);
            Route::put('/{id}', [GuruController::class, 'update']);
            Route::delete('/{id}', [GuruController::class, 'destroy']);
        });

        // ===== SISWA MANAGEMENT (ADMIN) =====
        Route::prefix('admin/siswa')->middleware('checkrole:admin')->group(function () {
            Route::get('/', [SiswaController::class, 'index']);
            Route::post('/', [SiswaController::class, 'store']);
            Route::put('/{id}', [SiswaController::class, 'update']);
            Route::delete('/{id}', [SiswaController::class, 'destroy']);
        });

        // ===== MASTER DATA MANAGEMENT (ADMIN) =====
        Route::prefix('admin/master')->middleware('checkrole:admin')->group(function () {
            // Jurusan
            Route::get('/jurusan', [MasterDataController::class, 'getJurusans']);
            Route::post('/jurusan', [MasterDataController::class, 'createJurusan']);
            Route::put('/jurusan/{id}', [MasterDataController::class, 'updateJurusan']);
            Route::delete('/jurusan/{id}', [MasterDataController::class, 'deleteJurusan']);

            // Kelas
            Route::get('/kelas', [MasterDataController::class, 'getKelas']);
            Route::post('/kelas', [MasterDataController::class, 'createKelas']);
            Route::put('/kelas/{id}', [MasterDataController::class, 'updateKelas']);
            Route::delete('/kelas/{id}', [MasterDataController::class, 'deleteKelas']);

            // Rombel
            Route::get('/rombel', [MasterDataController::class, 'getRombels']);
            Route::post('/rombel', [MasterDataController::class, 'createRombel']);
            Route::put('/rombel/{id}', [MasterDataController::class, 'updateRombel']);
            Route::delete('/rombel/{id}', [MasterDataController::class, 'deleteRombel']);
        });
    });

