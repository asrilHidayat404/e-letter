<?php

namespace App\Http\Controllers;

use App\Models\SuratTemplate;
use Illuminate\Http\Request;

class SuratTemplateController extends Controller
{
    public function index()
    {
        // dd("ok");
        $templates = SuratTemplate::orderBy('jenis_surat')->get();
        return view('template.index', compact('templates'));
    }
    public function create()
    {
        // List jenis surat yang tersedia
        $jenisSuratList = [
            'Surat Keterangan Kematian',
            'Surat Keterangan Penghasilan Orang Tua',
            'Surat Pengantar Pindah Antar Kabupaten/Kota atau Provinsi',
            'Surat Keterangan Pindah Kawin',
            'Surat Keterangan Usaha',
            'Surat Keterangan Ahli Waris',
            'Surat Keterangan Melakukan Penelitian',
            'Surat Keterangan Harga Tanah',
            'Surat Keterangan Jual Beli Tanah',
            'Surat Persetujuan Orang Tua',
            'Surat Persetujuan Mempelai',
        ];

        return view('template.create', compact('jenisSuratList'));
    }

    // ⭐ STORE - Simpan template baru
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'jenis_surat' => 'required|string|max:255|unique:surat_templates,jenis_surat',
            'nama_template' => 'required|string|max:255',
            'content' => 'required|string',
            'css' => 'nullable|string',
            'ttd_position' => 'required|in:left,center,right',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        SuratTemplate::create($validated);

        return redirect()->route('dashboard.surat.template')
            ->with('success', 'Template berhasil ditambahkan!');
    }
    public function edit($id)
    {
        $template = SuratTemplate::findOrFail($id);
        return view('template.edit', compact('template'));
    }

    public function update(Request $request, $id)
    {
        // 1. Cari template berdasarkan ID
        $template = SuratTemplate::findOrFail($id);

        // 2. Validasi dengan unique yang mengabaikan ID sendiri
        $validated = $request->validate([
            'jenis_surat' => 'required|string|max:255|unique:surat_templates,jenis_surat,' . $id,
            'nama_template' => 'required|string|max:255',
            'content' => 'required|string',
            'css' => 'nullable|string',
            'ttd_position' => 'required|in:left,center,right',
            'is_active' => 'boolean',
        ]);

        // 3. Set is_active dari checkbox
        $validated['is_active'] = $request->has('is_active');

        // 4. Update model yang sudah ditemukan
        $template->update($validated);

        return redirect()->route('dashboard.surat.template')
            ->with('success', 'Template berhasil diedit!');
    }
    // app/Http/Controllers/SuratTemplateController.php

    /**
     * Preview template
     */
    public function preview($id)
    {
        try {
            $template = SuratTemplate::findOrFail($id);

            // Data dummy untuk preview
            $dummyData = [
                'nama' => 'ASBIYA',
                'nik' => '3529134307450004',
                'tempat_lahir' => 'Sumenep',
                'tanggal_lahir' => '1945-07-03',
                'pekerjaan' => 'Petani/Pekebun',
                'alamat' => 'Dusun CAMPAKA RT 001 RW 002 Desa Campaka',
                'tanggal_meninggal' => '2024-04-07',
                'hari_meninggal' => 'Rabu 07-04-2024',
                'tempat_kematian' => 'CAMPAKA',
                'sebab_meninggal' => 'Sakit',
                'yang_melaporkan' => 'AH.MUKHLISH',
                'warga_negara' => 'Indonesia',
                'keterangan_visum' => '-',
                'tanggal_surat' => '18 Juli 2026',
            ];

            // TTD dummy
            $ttd = null;

            // Render template
            $content = $template->render($dummyData, $ttd);

            return response()->json([
                'success' => true,
                'rendered_content' => $content,
                'css' => $template->css ?? '',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat preview: ' . $e->getMessage()
            ], 500);
        }
    }
}
