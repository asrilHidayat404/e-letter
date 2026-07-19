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
        // dd([$data, $ttd, $this->content]);

        foreach ($data as $key => $value) {
            // ⭐ SKIP jika value adalah array atau object
            if (is_array($value) || is_object($value)) {
                continue;
            }

            $value = $value ?? '-';
            $value = (string) $value;

            $content = str_replace('{{ $' . $key . ' }}', $value, $content);
            $content = str_replace('{{ $' . $key . '}}', $value, $content);
            $content = str_replace('{{ ' . $key . ' }}', $value, $content);
            $content = str_replace('{{ ' . $key . '}}', $value, $content);
        }
        // ⭐ FORCE GANTI {{ $ttd }} MENJADI {{ ttd }}
        $content = str_replace('{{ $ttd }}', '{{ ttd }}', $content);
        $content = str_replace('{{ $ttd}}', '{{ ttd }}', $content);

        // Bersihkan placeholder yang tidak terpakai
        $content = preg_replace('/\{\{[^}]*\}\}/', '', $content);

        // Inject TTD
        // dd($ttd);
        $content = $this->injectTtd($content, $ttd);
        // dd($content);
        return $content;
    }

    protected function injectTtd($content, $ttd)
    {
        // Jika tidak ada TTD, kembalikan content
        if (empty($ttd) || empty($ttd['data'])) {
            return $content;
        }

        $position = $this->ttd_position ?? 'right';
        $alignClass = $position === 'center' ? 'center' : ($position === 'left' ? 'flex-start' : 'flex-end');

        // ⭐ Buat HTML TTD dengan data dari $ttd
        $ttdHtml = '
    <div class="ttd-container" style="margin-top: 40px; page-break-inside: avoid; display: flex; justify-content: ' . $alignClass . ';">
        <div style="display: inline-block; text-align: ' . $position . '; min-width: 220px;">
            <p style="font-size: 12px; color: #666; margin-bottom: 5px;">Mengetahui,</p>
            <div style="margin: 10px 0; min-height: 70px;">
                <img src="' . $ttd['data'] . '" alt="Tanda Tangan" style="max-height: 70px;">
            </div>
            <div style="font-weight: bold; font-size: 14px;">' . ($ttd['name'] ?? '_________________') . '</div>
            <div style="font-size: 12px; color: #555;">' . ($ttd['position'] ?? 'Kepala Desa') . '</div>
            <div style="font-size: 10px; color: #888; margin-top: 3px;">' . \Carbon\Carbon::parse($ttd['date'])->translatedFormat('d F Y') . '</div>
        </div>
    </div>';

        // ⭐ Ganti {{ ttd }} dengan HTML TTD
        $content = str_replace('{{ ttd }}', $ttdHtml, $content);

        return $content;
    }
}
