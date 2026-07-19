<?php

use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\PengajuanPermohonanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SuratGenerateController;
use App\Http\Controllers\SuratTTdController;
use App\Http\Controllers\SuratTemplateController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\JenisSuratAttributeController;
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
// routes/web.php


    // ⭐ Jenis Surat
    Route::get('/dashboard/jenis-surat', [JenisSuratController::class, 'index'])
        ->name('jenis-surat.index');

    Route::get('/dashboard/jenis-surat/create', [JenisSuratController::class, 'create'])
        ->name('jenis-surat.create');

    Route::post('/dashboard/jenis-surat', [JenisSuratController::class, 'store'])
        ->name('jenis-surat.store');

    // ⭐ PERBAIKI: show dan edit harus beda URL
    Route::get('/dashboard/jenis-surat/{id}', [JenisSuratController::class, 'show'])
        ->name('jenis-surat.show');

    // ⭐ PERBAIKI: edit pakai /edit
    Route::get('/dashboard/jenis-surat/{id}/edit', [JenisSuratController::class, 'edit'])
        ->name('jenis-surat.edit');

    Route::put('/dashboard/jenis-surat/{id}', [JenisSuratController::class, 'update'])
        ->name('jenis-surat.update');

    Route::delete('/dashboard/jenis-surat/{id}', [JenisSuratController::class, 'destroy'])
        ->name('jenis-surat.destroy');

    Route::patch('/dashboard/jenis-surat/{id}/toggle-active', [JenisSuratController::class, 'toggleActive'])
        ->name('jenis-surat.toggle-active');

    Route::patch('/dashboard/jenis-surat/{id}/restore', [JenisSuratController::class, 'restore'])
        ->name('jenis-surat.restore');

     // ⭐ Jenis Surat Attributes
    Route::get('/dashboard/jenis-surat/{jenisSuratId}/attributes', [JenisSuratAttributeController::class, 'index'])
        ->name('jenis-surat.attributes.index');

    Route::post('/dashboard/jenis-surat/{jenisSuratId}/attributes', [JenisSuratAttributeController::class, 'store'])
        ->name('jenis-surat.attributes.store');

    Route::put('/dashboard/jenis-surat/{jenisSuratId}/attributes/{attributeId}', [JenisSuratAttributeController::class, 'update'])
        ->name('jenis-surat.attributes.update');

    Route::delete('/dashboard/jenis-surat/{jenisSuratId}/attributes/{attributeId}', [JenisSuratAttributeController::class, 'destroy'])
        ->name('jenis-surat.attributes.destroy');

    Route::patch('/dashboard/jenis-surat/{jenisSuratId}/attributes/{attributeId}/toggle-form', [JenisSuratAttributeController::class, 'toggleForm'])
        ->name('jenis-surat.attributes.toggle-form');

    Route::patch('/dashboard/jenis-surat/{jenisSuratId}/attributes/{attributeId}/toggle-surat', [JenisSuratAttributeController::class, 'toggleSurat'])
        ->name('jenis-surat.attributes.toggle-surat');


    Route::get('/dashboard', function () {
        $users = User::where('role_id', 3)->get();
        return view('dashboard', compact("users"));
    })->name('dashboard');

    Route::middleware(['auth'])->prefix('settings')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/update', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/reset', [SettingController::class, 'reset'])->name('settings.reset');
        Route::post('/upload-logo', [SettingController::class, 'uploadLogo'])->name('settings.upload-logo');
    });

    Route::get('/dashboard/log-activity', [LogActivityController::class, 'index'])->name('dashboard.log-activity');
    Route::get('/dashboard/settings', [LogActivityController::class, 'index'])->name('dashboard.log-activity');

    Route::get('/dashboard/template', [SuratTemplateController::class, 'index'])->name('dashboard.surat.template');
    Route::get('/dashboard/template/{jenisSurat}/create', [SuratTemplateController::class, 'create'])->name('dashboard.template.create'); // ⭐ Tambahkan
    Route::post('/dashboard/template/store', [SuratTemplateController::class, 'store'])->name('dashboard.template.store'); // ⭐

    Route::get('/dashboard/template/{jenisSurat}/edit', [SuratTemplateController::class, 'edit'])->name('dashboard.template.edit');
    Route::put('/dashboard/template/{id}/update', [SuratTemplateController::class, 'update'])->name('dashboard.template.update');

    Route::get('/dashboard/surat/generate/{id}', [SuratGenerateController::class, 'generate'])
        ->name('dashboard.surat.generate');

    Route::get('/dashboard/surat/pdf/{id}', [SuratGenerateController::class, 'downloadPdf'])
        ->name('dashboard.surat.pdf');

    Route::get('/dashboard/template/{id}/preview', [SuratTemplateController::class, 'preview'])
        ->name('dashboard.template.preview');
    Route::post('/dashboard/update-status-surat/{pengajuan}', [PengajuanPermohonanController::class, 'updateStatusSurat'])->name('update-status-surat');
    Route::get('/dashboard/pengajuan/{pengajuan}/detail', [PengajuanPermohonanController::class, 'getDetail'])->name('getDetail');

    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard/manajemen-user', [UserController::class, 'index'])->name('dashboard.manajemen.user');
        Route::put('/dashboard/manajemen-user/{user}', [UserController::class, 'update'])->name('dashboard.manajemen.user.update');
        Route::delete('/dashboard/manajemen-user/{user}', [UserController::class, 'destroy'])->name('dashboard.manajemen.user.destroy');
        Route::get('/dashboard/users/create', [UserController::class, 'create'])->name('dashboard.manajemen.user.create');
        Route::post('/dashboard/users/store', [UserController::class, 'store'])->name('dashboard.manajemen.user.store');
        Route::delete('/dashboard/pengajuan/delete/{pengajuan}', [PengajuanPermohonanController::class, 'destroy'])->name('dashboard.manajemen.surat.destroy');
        Route::post('/dashboard/simpan-ttd/{id}', [SuratTTdController::class, 'simpanTtd'])
            ->name('dashboard.simpan-ttd')
            ->middleware(['admin']);

        // Hapus tanda tangan (Hanya Admin)
        Route::delete('/dashboard/hapus-ttd/{id}', [SuratTTdController::class, 'hapusTtd'])
            ->name('dashboard.hapus-ttd')
            ->middleware(['admin']);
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
    // routes/web.php
    Route::get('/pengajuan/{pengajuan}/cetak', [SuratTTdController::class, 'cetakSurat'])->name('pengajuan.cetak');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
