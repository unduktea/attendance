<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CutisController;
use App\Http\Controllers\LembursController;
use App\Http\Controllers\MstusersController;
use App\Http\Controllers\YuserController;
use App\Http\Controllers\TrTiketController;
use App\Http\Controllers\JenisTiketController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\TrPeringatanController;
use App\Http\Controllers\PenghasilanDanPotonganController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('mstuser/absen', [MstusersController::class, 'fileabsen']);
Route::post('mstuser/absenjne', [MstusersController::class, 'fileabsenjne']);

// --- attendance ---
Route::post('attendance/list', [AttendanceController::class, 'list']);
Route::post('attendance/daftar', [AttendanceController::class, 'daftar']);
Route::get('attendance/{empid}/{attdate}', [AttendanceController::class, 'show']);
Route::post('attendance', [AttendanceController::class, 'store']);

// --- lemburs ---
Route::get('lembur/{empid}/{tanggal}/{status}', [LembursController::class, 'unik']);
Route::get('lembur/{id}/show', [LembursController::class, 'show']);
Route::post('lembur/list', [LembursController::class, 'list']);
Route::post('lembur/daftar', [LembursController::class, 'listPakeId']);
Route::post('lembur/alist', [LembursController::class, 'aListLembur']);
Route::post('lembur', [LembursController::class, 'store']);

// --- cuti ---
Route::post('cuti/adminlist', [CutisController::class, 'adminList']);
Route::post('cuti/list', [CutisController::class, 'list']);
Route::get('cuti/{id}', [CutisController::class, 'show']);
Route::post('cuti', [CutisController::class, 'store']);

// --- emp ---
Route::get('emp/{id}', [EmpController::class, 'show']);
Route::patch('emp/{id}', [EmpController::class, 'update']);
Route::delete('emp/{id}', [EmpController::class, 'destroy']);
Route::get('emp', [EmpController::class, 'index']);

// --- yuser ---
Route::post('yuser/periksa', [YuserController::class, 'periksa']);
Route::get('yuser/{id}', [YuserController::class, 'show']);
Route::patch('yuser/{id}', [YuserController::class, 'update']);
Route::delete('yuser/{id}', [YuserController::class, 'destroy']);
Route::get('yuser', [YuserController::class, 'index']);

// --- tr_tiket ---
Route::get('tr-tiket/{id}/delete', [TrTiketController::class, 'destroy'])->name('tr-tiket.destroy');
Route::get('tr-tiket/{id}', [TrTiketController::class, 'show'])->name('tr-tiket.show');
Route::post('tr-tiket/update', [TrTiketController::class, 'update'])->name('tr-tiket.update');
Route::post('tr_tiket/bulan', [TrTiketController::class, 'filterBulan'])->name('tr-tiket.bulan');
Route::get('tr-tiket', [TrTiketController::class, 'index'])->name('tr-tiket.index');
Route::post('tr-tiket', [TrTiketController::class, 'store'])->name('tr-tiket.store');

// --- jenis_tiket ---
Route::get('jenis-tiket/umpan-dropdown', [JenisTiketController::class, 'umpanDropdown'])
    ->name('jenis-tiket.umpan');

// --- tr_peringatan ---
Route::get('tr-tiket/{id}/delete', [TrTiketController::class, 'destroy'])->name('tr-tiket.destroy');
Route::post('tr-tiket/update', [TrTiketController::class, 'update'])->name('tr-tiket.update');
Route::post('tr_tiket/bulan', [TrTiketController::class, 'filterBulan'])->name('tr-tiket.bulan');
Route::get('tr-tiket/{id}', [TrTiketController::class, 'show'])->name('tr-tiket.show');
Route::get('tr-tiket', [TrTiketController::class, 'index'])->name('tr-tiket.index');
Route::post('tr-tiket', [TrTiketController::class, 'store'])->name('tr-tiket.store');

// --- news ---
Route::get('berita/{id}/delete', [BeritaController::class, 'destroy']);
Route::post('berita/update', [BeritaController::class, 'update'])->name('berita.update');
Route::get('berita/{id}', [BeritaController::class, 'show']);
Route::get('berita', [BeritaController::class, 'index'])->name('berita.index');
Route::post('berita', [BeritaController::class, 'store'])->name('berita.store');

// --- tr_peringatan ---
Route::get('peringatan/{kepada}/history', [TrPeringatanController::class, 'history']);
Route::get('peringatan/{nomer}/delete', [TrPeringatanController::class, 'destroy']);
Route::post('peringatan/update', [TrPeringatanController::class, 'update'])->name('peringatan.update');
Route::get('peringatan/{nomer}', [TrPeringatanController::class, 'show']);
Route::get('peringatan', [TrPeringatanController::class, 'index'])->name('peringatan.index');
Route::post('peringatan', [TrPeringatanController::class, 'store'])->name('peringatan.store');

// --- penghasilan dan potongan ---
Route::get('penghasilan/{no_pegawai}/{periode}/slipgaji', [PenghasilanDanPotonganController::class, 'slipGaji']);
Route::get('penghasilan/{no_pegawai}/listperiode', [PenghasilanDanPotonganController::class, 'listPeriode']);
Route::get('penghasilan/{nomer}/delete', [PenghasilanDanPotonganController::class, 'destroy']);
Route::post('penghasilan/update', [PenghasilanDanPotonganController::class, 'update'])
    ->name('penghasilan.update');
Route::get('penghasilan/{nomer}', [PenghasilanDanPotonganController::class, 'show']);
Route::get('penghasilan', [PenghasilanDanPotonganController::class, 'index'])->name('penghasilan.index');
Route::post('penghasilan', [PenghasilanDanPotonganController::class, 'store'])->name('penghasilan.store');
