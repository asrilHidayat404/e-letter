<?php
// app/Http/Controllers/SuratGenerateController.php

namespace App\Http\Controllers;

use App\Models\PengajuanPermohonan;
use App\Models\SuratTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuratGenerateController extends Controller
{
    /**
     * Generate surat dari pengajuan
     */
    public function generate($id)
    {
        // 1. Ambil data pengajuan
        $pengajuan = PengajuanPermohonan::with('ttd.user')->findOrFail($id);

        // 2. Validasi status
        if ($pengajuan->status != 'disetujui') {
            return redirect()->back()->with('error', 'Surat belum disetujui, tidak bisa dicetak.');
        }

        // 3. Ambil template berdasarkan jenis surat
        $template = SuratTemplate::getByJenisSurat($pengajuan->jenis_surat);

        if (!$template) {
            return redirect()->back()->with('error', 'Template surat tidak ditemukan.');
        }

        // 4. Gabungkan semua data
        $data = $pengajuan->toArray();
        $additionalData = $pengajuan->additional_data ?? [];
        if (is_string($additionalData)) {
            $additionalData = json_decode($additionalData, true) ?? [];
        }
        $allData = array_merge($data, $additionalData);

        // 5. Tambahkan data sistem
        $allData['tanggal_surat'] = now()->translatedFormat('d F Y');
        $allData['tanggal_surat_lengkap'] = now()->translatedFormat('l, d F Y');

        // 6. Ambil TTD
        $ttd = null;
        if ($pengajuan->ttd) {
            $ttd = [
                'data' => $pengajuan->ttd->ttd_data,
                'name' => $pengajuan->ttd->nama_penandatangan,
                'position' => 'Kepala Desa',
                'date' => $pengajuan->ttd->ttd_date,
            ];
        }
        // dd($allData);


        // 7. Render template
        $content = $template->render($allData, $ttd);
        $css = $template->css ?? '';

        // 8. Tampilkan surat
        return view('generate-surat.index', compact('pengajuan', 'content', 'css', 'ttd', 'allData'));
    }

    /**
     * Download PDF
     */
    public function downloadPdf($id)
    {
        $pengajuan = PengajuanPermohonan::with('ttd.user')->findOrFail($id);

        if ($pengajuan->status != 'disetujui') {
            return redirect()->back()->with('error', 'Surat belum disetujui.');
        }

        $template = SuratTemplate::getByJenisSurat($pengajuan->jenis_surat);

        if (!$template) {
            return redirect()->back()->with('error', 'Template surat tidak ditemukan.');
        }

        $data = $pengajuan->toArray();
        $additionalData = $pengajuan->additional_data ?? [];
        if (is_string($additionalData)) {
            $additionalData = json_decode($additionalData, true) ?? [];
        }
        $allData = array_merge($data, $additionalData);
        $allData['tanggal_surat'] = now()->translatedFormat('d F Y');

        $ttd = null;
        if ($pengajuan->ttd) {
            $ttd = [
                'data' => $pengajuan->ttd->ttd_data,
                'name' => $pengajuan->ttd->nama_penandatangan,
                'position' => 'Kepala Desa',
                'date' => $pengajuan->ttd->ttd_date,
            ];
        }

        $content = $template->render($allData, $ttd);
        $css = $template->css ?? '';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('surat.pdf', compact('pengajuan', 'content', 'css', 'ttd'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('surat_' . $pengajuan->id . '.pdf');
    }
}
