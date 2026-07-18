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
        'jenis_surat',
        'detail_permohonan',
        'pengaju_id',
        'status',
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
}
