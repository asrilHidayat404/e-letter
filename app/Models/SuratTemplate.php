<?php
// app/Models/SuratTemplate.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratTemplate extends Model
{
    protected $table = 'surat_templates';

    protected $fillable = [
        'jenis_surat',
        'nama_template',
        'content',
        'css',
        'ttd_position',
        'is_active',
    ];

    /**
     * Get template by jenis surat
     */
    public static function getByJenisSurat($jenisSurat)
    {
        // dd($jenisSurat);
        // dd(self::where('jenis_surat', $jenisSurat)
        //     ->where('is_active', true)
        //     ->first());
        return self::where('jenis_surat', $jenisSurat)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Render template dengan data
     */
public function render($data, $ttd = null)
{
    $content = $this->content;

    // Ganti semua placeholder data biasa
    foreach ($data as $key => $value) {
        if (is_array($value) || is_object($value)) {
            continue;
        }

        $value = $value ?? '-';
        $value = (string) $value;

        // Untuk HTML (logo, ttd, dll) gunakan {!! !!} - TIDAK DIESCAPE
        $content = str_replace('{!! $' . $key . ' !!}', $value, $content);
        $content = str_replace('{!! ' . $key . ' !!}', $value, $content);

        // Untuk teks biasa - DIESCAPE
        $content = str_replace('{{ $' . $key . ' }}', e($value), $content);
        $content = str_replace('{{ $' . $key . '}}', e($value), $content);
        $content = str_replace('{{ ' . $key . ' }}', e($value), $content);
        $content = str_replace('{{ ' . $key . '}}', e($value), $content);
    }

    // ⭐ GANTI PLACEHOLDER TTD
    // Hapus placeholder {{ $ttd }} dari content
    $content = str_replace('{{ $ttd }}', '', $content);
    $content = str_replace('{{ $ttd}}', '', $content);
    $content = str_replace('{{ ttd }}', '', $content);
    $content = str_replace('{{ ttd}}', '', $content);

    // Inject TTD dengan HTML
    $content = $this->injectTtd($content, $ttd);

    // Bersihkan placeholder yang tidak terpakai
    $content = preg_replace('/\{\{[^}]*\}\}/', '', $content);
    $content = preg_replace('/\{\!![^}]*\!\}/', '', $content);

    return $content;
}

protected function injectTtd($content, $ttd)
{
    // Jika tidak ada TTD, kembalikan content
    if (empty($ttd) || empty($ttd['data'])) {
        return $content;
    }
    // dd($ttd);

    $position = $this->ttd_position ?? 'right';
    $alignClass = $position === 'center' ? 'center' : ($position === 'left' ? 'flex-start' : 'flex-end');

    // ⭐ BUAT HTML TTD
    $ttdHtml = '
                <img src="' . $ttd['data'] . '" alt="Tanda Tangan" style="max-height: 60px; max-width: 200px;">';

    // ⭐ GANTI {!! $ttd !!} dengan HTML TTD
    $content = str_replace('{!! $ttd !!}', $ttdHtml, $content);
    $content = str_replace('{!! ttd !!}', $ttdHtml, $content);

    return $content;
}


}
