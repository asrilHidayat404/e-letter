<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratTtd;
use App\Models\PengajuanPermohonan;
use App\Models\SuratTemplate;
use Illuminate\Support\Facades\Auth;

class SuratTTdController extends Controller
{

    /**
     * Simpan tanda tangan elektronik
     */
    public function simpanTtd(Request $request, $id)
    {
        try {
            $pengajuan = PengajuanPermohonan::findOrFail($id);

            if ($pengajuan->status != 'disetujui') {
                return response()->json([
                    'success' => false,
                    'message' => 'Surat belum disetujui. Status harus "disetujui" untuk menambahkan tanda tangan.'
                ], 422);
            }

            if ($pengajuan->ttd()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Surat ini sudah memiliki tanda tangan. Hapus dulu jika ingin mengganti.'
                ], 422);
            }

            $validated = $request->validate([
                'ttd_data' => 'required|string',
                'nama_penandatangan' => 'required|string|max:100',
            ]);

            $ttd = SuratTtd::create([
                'pengajuan_id' => $id,
                'nama_penandatangan' => $validated['nama_penandatangan'],
                'ttd_data' => $validated['ttd_data'],
                'ttd_date' => now(),
                'user_id' => Auth::user()->id_user,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tanda tangan berhasil disimpan.',
                'data' => $ttd
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get daftar tanda tangan untuk surat
     */
    public function getDaftarTtd($id)
    {
        try {
            $pengajuan = PengajuanPermohonan::with('ttd.user')->findOrFail($id);

            if ($pengajuan->ttd) {
                $data = [
                    'id' => $pengajuan->ttd->id,
                    'nama' => $pengajuan->ttd->nama_penandatangan,
                    'ttd_date' => $pengajuan->ttd->ttd_date->format('d/m/Y H:i'),
                    'ttd_data' => $pengajuan->ttd->ttd_data,
                    'user' => $pengajuan->ttd->user->name ?? null,
                ];
            } else {
                $data = null;
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus tanda tangan
     */
    public function hapusTtd($id)
    {
        try {
            $ttd = SuratTtd::findOrFail($id);
            $ttd->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tanda tangan berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cetak surat dengan tanda tangan
     */
    public function cetakSurat($id)
    {
        $pengajuan = PengajuanPermohonan::with('ttd.user')->findOrFail($id);

        if ($pengajuan->status != 'disetujui') {
            return redirect()->back()->with('error', 'Surat belum disetujui, tidak bisa dicetak.');
        }

        // Ambil template dari database
        $template = SuratTemplate::getByJenisSurat($pengajuan->jenis_surat);

        if (!$template) {
            return redirect()->back()->with('error', 'Template surat tidak ditemukan.');
        }

        // Gabungkan data utama dengan additional_data
        $data = $pengajuan->toArray();

        // ⭐ DECODE additional_data dari JSON ke array
        $additionalData = [];
        if ($pengajuan->additional_data) {
            $additionalData = json_decode($pengajuan->additional_data, true);
        }

        $allData = array_merge($data, $additionalData);
        $allData['logo_surat'] = '<img src="{{ asset("image/logo.png") }}" alt="Logo" style="width:60px;height:auto;">';
        $allData['tanggal_surat'] = \Carbon\Carbon::now()->translatedFormat('d F Y');

        // Data TTD
        $ttd = null;
        if ($pengajuan->ttd) {
            $ttd = [
                'data' => $pengajuan->ttd->ttd_data,
                'name' => $pengajuan->ttd->nama_penandatangan,
                'position' => 'Kepala Desa',
                'date' => $pengajuan->ttd->ttd_date,
            ];
        }

        // Render template
        // dd([$allData, $ttd['data']]);
        $content = $template->render($allData, $ttd);

        $css = $template->css ?? '';
        // dd($content);
        return view('template-surat.index', compact('pengajuan', 'content', 'css', 'ttd'));
    }
}
