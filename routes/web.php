<?php

use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\PengajuanPermohonanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/format', function () {
    return view('format');
});


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $users = User::where('role_id', 3)->get();
        return view('dashboard', compact("users"));
    })->name('dashboard');

    Route::get('/dashboard/log-activity', [LogActivityController::class, 'index'])->name('dashboard.log-activity');
Route::post('/dashboard/update-status-surat/{pengajuan}', [PengajuanPermohonanController::class, 'updateStatusSurat'])->name('update-status-surat');
Route::get('/dashboard/pengajuan/{pengajuan}/detail', [PengajuanPermohonanController::class, 'getDetail'])->name('getDetail');

    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard/manajemen-user', [UserController::class, 'index'])->name('dashboard.manajemen.user');
        Route::put('/dashboard/manajemen-user/{user}', [UserController::class, 'update'])->name('dashboard.manajemen.user.update');
        Route::delete('/dashboard/manajemen-user/{user}', [UserController::class, 'destroy'])->name('dashboard.manajemen.user.destroy');
        Route::get('/dashboard/users/create', [UserController::class, 'create'])->name('dashboard.manajemen.user.create');
        Route::post('/dashboard/users/store', [UserController::class, 'store'])->name('dashboard.manajemen.user.store');
        Route::delete('/dashboard/pengajuan/delete/{pengajuan}', [PengajuanPermohonanController::class, 'destroy'])->name('dashboard.manajemen.surat.destroy');
    });
    Route::get('/dashboard/daftar-pengajuan', [PengajuanPermohonanController::class, 'index'])->name('dashboard.pengajuan.index');
    Route::get('/data', [PengajuanPermohonanController::class, 'getData'])->name('dashboard.pengajuan.data');

    Route::middleware(['masyarakat'])->group(function () {
        Route::get('/dashboard/pengajuan', [PengajuanPermohonanController::class, 'create'])
            ->name('pengajuan.create');
        Route::post('/dashboard/pengajuan', [PengajuanPermohonanController::class, 'store'])
            ->name('pengajuan.store');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/pengajuan/{pengajuan}/cetak', [PengajuanPermohonanController::class, 'cetakSurat'])->name('pengajuan.cetak');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
