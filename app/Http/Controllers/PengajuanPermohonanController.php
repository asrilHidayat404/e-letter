<?php

namespace App\Http\Controllers;

use App\Models\PengajuanPermohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables; // IMPORTANT: Tambahkan ini!
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use App\Models\JenisSurat;

class PengajuanPermohonanController extends Controller
{
    /**
     * Display a listing of pengajuan.
     */
    public function index()
    {
        return view('pengajuan.index');
    }

    public function create()
    {
            $jenisSurats = JenisSurat::with(['attributes' => function($query) {
        $query->where('is_show_in_form', true)->orderBy('order');
    }])->where('is_active', true)->get();


        return view('masyarakat.pengajuan.create', compact('jenisSurats'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        // 1️⃣ Validasi input
        $validated = $request->validate([
            'nama'               => 'required|string|max:100',
            'telepon'            => 'required|string|max:15',
            'ktp'                => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'jenis_surat'        => 'required|max:100',
            'detail_permohonan'  => 'required|string',
        ]);

        // 2️⃣ Upload file KTP
        $ktpPath = $request->file('ktp')->store('pengajuan/ktp', 'public');

        $excludeFields = ['nama', 'telepon', 'ktp', 'jenis_surat', 'detail_permohonan', '_token', '_method'];
        $additionalData = [];
        foreach ($request->all() as $key => $value) {
            if (!in_array($key, $excludeFields) && !empty($value)) {
                $additionalData[$key] = $value;
            }
        }

        $additionalDataJson = json_encode($additionalData);
        // dd($validated);
        // 3️⃣ Simpan ke database
        PengajuanPermohonan::create([
            'nama'              => $validated['nama'],
            'telepon'           => $validated['telepon'],
            'ktp'               => $ktpPath,
            'jenis_surat_id'       => $validated['jenis_surat'],
            'detail_permohonan' => $validated['detail_permohonan'],
            'pengaju_id'        => Auth::user()->id_user,
            'status'            => 'diajukan',
            'additional_data'   => $additionalDataJson,
        ]);

        // 4️⃣ Redirect + notifikasi
        return redirect()
            ->route('pengajuan.create')
            ->with('success', 'Permohonan berhasil diajukan dan menunggu proses verifikasi.');
    }

    /**
     * Get data for DataTables using Yajra.
     */
    public function getData(Request $request)
    {
        if ($request->ajax()) {
            // Query berdasarkan role
            if (Auth::user()->role->role_name == "admin" || Auth::user()->role->role_name == "staff") {
                $data = PengajuanPermohonan::query();
            } else {
                $data = PengajuanPermohonan::where('pengaju_id', Auth::user()->id_user);
            }

            return DataTables::of($data)
                // JANGAN gunakan addIndexColumn() karena mengganggu search
                // ->addIndexColumn() // <-- HAPUS INI!

                // Tambahkan nomor urut manual
                ->addColumn('DT_RowIndex', function ($row) use ($request) {
                    static $index = 0;
                    $start = $request->input('start', 0);
                    return ++$index + $start;
                })

                // Kolom status badge
                ->addColumn('status_badge', function ($row) {
                    $config = [
                        'diajukan' => [
                            'bg' => 'bg-yellow-100',
                            'text' => 'text-yellow-800',
                            'border' => 'border-yellow-200',
                            'icon' => '⏳',
                        ],
                        'divalidasi' => [
                            'bg' => 'bg-blue-100',
                            'text' => 'text-blue-800',
                            'border' => 'border-blue-200',
                            'icon' => '✓',
                        ],
                        'disetujui' => [
                            'bg' => 'bg-green-100',
                            'text' => 'text-green-800',
                            'border' => 'border-green-200',
                            'icon' => '✅',
                        ],
                        'ditolak' => [
                            'bg' => 'bg-red-100',
                            'text' => 'text-red-800',
                            'border' => 'border-red-200',
                            'icon' => '❌',
                        ],
                    ];
                    $config = $config[$row->status] ?? $config['diajukan'];

                    return '
                        <div class="flex items-center gap-2">
                            <span class="text-sm">' . $config['icon'] . '</span>
                            <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full ' . $config['bg'] . ' ' . $config['text'] . ' border ' . $config['border'] . '">
                                ' . ucfirst($row->status) . '
                            </span>
                        </div>
                    ';
                })

                // Kolom action
                // Di method getData() - bagian addColumn('action')

                ->addColumn('action', function ($row) {
                    $actions = '
        <div class="relative inline-block text-left">
            <button type="button" onclick="toggleActions(event, \'' . $row->id . '\')"
                class="inline-flex items-center justify-center w-8 h-8 text-gray-400 transition-colors rounded-lg hover:text-gray-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                </svg>
            </button>
            <div id="actions-' . $row->id . '" class="absolute right-0 z-50 hidden w-56 py-2 mt-2 origin-top-right bg-white border border-gray-200 rounded-lg shadow-xl">
                <div class="px-4 py-2 border-b border-gray-100">
                    <p class="text-xs font-medium text-gray-500">Pengajuan #' . substr($row->id, 0, 8) . '</p>
                </div>
                <button onclick="openDetail(\'' . $row->id . '\')"
                    class="flex items-center w-full px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 transition-colors group">
                    <div class="mr-3 p-1.5 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-colors">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <div class="text-left">
                        <div class="font-medium">Lihat Detail</div>
                        <div class="text-xs text-gray-500 mt-0.5">Informasi lengkap pengajuan</div>
                    </div>
                </button>
    ';

                    // Staff & Admin bisa ubah status
                    if (in_array(Auth::user()->role->role_name ?? 'user', ['staff'])) {
                        $actions .= '
                        <button onclick="openEditModal(\'' . $row->id . '\')"
                            class="flex items-center w-full px-4 py-2.5 text-sm text-gray-700 hover:bg-yellow-50 transition-colors group">
                            <div class="mr-3 p-1.5 bg-yellow-100 rounded-lg group-hover:bg-yellow-200 transition-colors">
                                <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="font-medium">Ubah Status</div>
                                <div class="text-xs text-gray-500 mt-0.5">Perbarui status permohonan</div>
                            </div>
                        </button>
                       <div class="my-1 border-t border-gray-100"></div>
                    ';
                    }

                    // =======================================================
                    // ========== TOMBOL TTD UNTUK ADMIN =====================
                    // =======================================================
                    if (Auth::user()->role->role_name == 'admin') {
                        $hasTtd = $row->ttd()->exists();

                        // Jika status disetujui dan BELUM ada TTD
                        if ($row->status == 'disetujui' && !$hasTtd) {
                            $actions .= '
                            <div class="my-1 border-t border-gray-100"></div>
                            <button onclick="openTtdModal(\'' . $row->id . '\')"
                                class="flex items-center w-full px-4 py-2.5 text-sm text-green-700 hover:bg-green-50 transition-colors group">
                                <div class="mr-3 p-1.5 bg-green-100 rounded-lg group-hover:bg-green-200 transition-colors">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <div class="font-medium">Tanda Tangan Elektronik</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Tambahkan tanda tangan digital</div>
                                </div>
                            </button>
                        ';
                        }
                        // Jika status disetujui dan SUDAH ada TTD
                        elseif ($row->status == 'disetujui' && $hasTtd) {
                            $actions .= '
                            <div class="my-1 border-t border-gray-100"></div>
                            <button onclick="viewTtd(\'' . $row->id . '\')"
                                class="flex items-center w-full px-4 py-2.5 text-sm text-blue-700 hover:bg-blue-50 transition-colors group">
                                <div class="mr-3 p-1.5 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-colors">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <div class="font-medium">Lihat Tanda Tangan</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Lihat tanda tangan yang sudah ada</div>
                                </div>
                            </button>
                            <button onclick="hapusTtdFromList(\'' . $row->id . '\')"
                                class="flex items-center w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors group">
                                <div class="mr-3 p-1.5 bg-red-100 rounded-lg group-hover:bg-red-200 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <div class="font-medium">Hapus Tanda Tangan</div>
                                    <div class="text-xs text-red-500 mt-0.5">Hapus tanda tangan yang sudah ada</div>
                                </div>
                            </button>
                        ';
                        }
                    }

                    // Hapus (hanya admin)
                    if (Auth::user()->role->role_name == 'admin') {
                        $actions .= '
                        <div class="my-1 border-t border-gray-100"></div>
                        <button onclick="deletePengajuan(\'' . $row->id . '\', \'' . $row->nama . '\')"
                            class="flex items-center w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors group">
                            <div class="mr-3 p-1.5 bg-red-100 rounded-lg group-hover:bg-red-200 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="font-medium">Hapus Pengajuan</div>
                                <div class="text-xs text-red-500 mt-0.5">Hapus permanen dari sistem</div>
                            </div>
                        </button>
                    ';
                    }

                    // Cetak (jika sudah disetujui)
                    if ($row->status == 'disetujui') {
                        $actions .= '
                        <div class="my-1 border-t border-gray-100"></div>
                        <button onclick="printSurat(\'' . $row->id . '\')"
                            class="flex items-center w-full px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50 transition-colors group">
                            <div class="mr-3 p-1.5 bg-green-100 rounded-lg group-hover:bg-green-200 transition-colors">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="font-medium">Cetak Surat</div>
                                <div class="text-xs text-gray-500 mt-0.5">Generate dokumen resmi</div>
                            </div>
                        </button>
                    ';
                    }

                    $actions .= '
            </div>
        </div>
    ';

                    return $actions;
                })
                // Kolom tambahan
                ->addColumn('initial', function ($row) {
                    return strtoupper(substr($row->nama, 0, 1));
                })
                ->addColumn('short_id', function ($row) {
                    return substr($row->id, 0, 8);
                })
                ->addColumn('created_date', function ($row) {
                    return Carbon::parse($row->created_at)->format('d/m/Y');
                })
                ->addColumn('created_time', function ($row) {
                    return Carbon::parse($row->created_at)->format('H:i');
                })

                // Tentukan kolom mana yang bisa di-search
                ->setTotalRecords(PengajuanPermohonan::count())
                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }
    }


    /**
     * Get detail pengajuan for modal.
     */
    public function getDetail($id)
    {
        try {
            $pengajuan = PengajuanPermohonan::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $pengajuan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Update status surat.
     */
    public function updateStatusSurat(Request $request, $id)
    {
        try {
            $pengajuan = PengajuanPermohonan::findOrFail($id);

            $validated = $request->validate([
                'status' => 'required|in:diajukan,divalidasi,disetujui,ditolak',
                'catatan' => 'nullable|string|max:500'
            ]);

            $pengajuan->status = $validated['status'];
            $pengajuan->save();

            // Jika status disetujui, simpan tanda tangan ke SESSION (bukan database)
            if ($validated['status'] == 'disetujui') {
                // Ambil data tanda tangan dari request (tidak disimpan ke DB)
                $ttdData = $request->input('ttd_data');
                $ttdName = $request->input('ttd_name', Auth::user()->name);
                $ttdPosition = $request->input('ttd_position', 'Kepala Desa');

                // Simpan ke session
                Session::put('ttd_' . $id, [
                    'data' => $ttdData,
                    'name' => $ttdName,
                    'position' => $ttdPosition,
                    'date' => now()->toDateTimeString(),
                ]);
            } else {
                // Jika status bukan disetujui, hapus tanda tangan dari session
                Session::forget('ttd_' . $id);
            }

            return response()->json([
                'success' => true,
                'message' => 'Status surat berhasil diperbaharui.',
                'data' => $pengajuan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete pengajuan.
     */
    public function destroy($id)
    {
        try {
            $pengajuan = PengajuanPermohonan::findOrFail($id);

            // Hapus file KTP jika ada
            if ($pengajuan->ktp && Storage::disk('public')->exists($pengajuan->ktp)) {
                Storage::disk('public')->delete($pengajuan->ktp);
            }

            $pengajuan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Surat berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus: ' . $e->getMessage()
            ], 500);
        }
    }
}
