<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class PengajuanPermohonan extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'nama',
        'telepon',
        'ktp',
        'jenis_surat_id',
        'detail_permohonan',
        'pengaju_id',
        'status',
        'additional_data'
    ];

    public function pengaju()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function transformAudit(array $data): array
    {
        $data['meta']['pengaju_id'] = $this->pengaju_id;
        $data['meta']['pengaju_nama'] = $this->nama;
        $data['meta']['jenis_surat'] = $this->jenis_surat;
        $data['meta']['detail_permohonan'] = $this->detail_permohonan;
        return $data;
    }

    public function ttd()
    {
        return $this->hasOne(SuratTtd::class, 'pengajuan_id');
    }

    /**
     * Cek apakah surat sudah ditandatangani
     */
    public function isTtdLengkap(): bool
    {
        return $this->ttd()->exists();
    }


    public function canPrint(): bool
    {
        return $this->status === 'disetujui' && $this->isTtdLengkap();
    }

    /**
     * Boot method untuk event
     */
    protected static function boot()
    {
        parent::boot();

        static::updating(function ($model) {
            // Jika status berubah dari disetujui ke status lain, hapus TTD
            if ($model->isDirty('status')) {
                $oldStatus = $model->getOriginal('status');
                $newStatus = $model->status;

                if ($oldStatus === 'disetujui' && $newStatus !== 'disetujui') {
                    // Hapus tanda tangan jika ada
                    if ($model->ttd) {
                        $model->ttd->delete();
                    }
                }
            }
        });
    }
    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }
}
