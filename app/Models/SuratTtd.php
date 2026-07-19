<?php
// app/Models/SuratTtd.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratTtd extends Model
{
    protected $table = 'surat_ttds';

    protected $fillable = [
        'pengajuan_id',
        'nama_penandatangan',
        'urutan',
        'ttd_data',
        'ttd_date',
        'user_id',
    ];

    protected $casts = [
        'ttd_date' => 'datetime',
        'urutan' => 'integer',
    ];

    // Relasi ke pengajuan
    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPermohonan::class, 'pengajuan_id');
    }

    // Relasi ke user (yang menandatangani)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scope untuk filter berdasarkan urutan
    public function scopeUrutan($query, $urutan)
    {
        return $query->where('urutan', $urutan);
    }
}
