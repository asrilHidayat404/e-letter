<?php
namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JenisSuratController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = JenisSurat::query();

        // 🔍 Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // 🎯 Filter status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'aktif');
        }

        // 📊 Pagination
        $jenisSurats = $query->latest()->paginate(10)->withQueryString();

        return view('jenis-surat.index', compact('jenisSurats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis-surat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // ✅ Validasi
        $validator = Validator::make($request->all(), [
            'kode' => 'required|string|max:50',
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'warna' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ], [
            'kode.required' => 'Kode jenis surat wajib diisi.',
            'kode.unique' => 'Kode sudah digunakan, silakan gunakan kode lain.',
            'nama.required' => 'Nama jenis surat wajib diisi.',
        ]);

        // dd($request->all());

        // if ($validator->fails()) {
        //     return redirect()->back()
        //         ->withErrors($validator)
        //         ->withInput();
        // }

        // 💾 Simpan
        $jenisSurat = JenisSurat::create([
            'kode' => strtoupper($request->kode),
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'icon' => $request->icon,
            'warna' => $request->warna ?? '#0d6efd',
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('jenis-surat.index')
            ->with('success', "Jenis surat '{$jenisSurat->nama}' berhasil ditambahkan.");
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $jenisSurat = JenisSurat::withTrashed()->findOrFail($id);
        return view('jenis-surat.show', compact('jenisSurat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);
        return view('jenis-surat.edit', compact('jenisSurat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);

        // ✅ Validasi
        $validator = Validator::make($request->all(), [
            'kode' => 'required|string|max:50|unique:jenis_surats,kode,' . $id,
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'warna' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ], [
            'kode.required' => 'Kode jenis surat wajib diisi.',
            'kode.unique' => 'Kode sudah digunakan, silakan gunakan kode lain.',
            'nama.required' => 'Nama jenis surat wajib diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // 💾 Update
        $jenisSurat->update([
            'kode' => strtoupper($request->kode),
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'icon' => $request->icon,
            'warna' => $request->warna ?? '#0d6efd',
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('jenis-surat.index')
            ->with('success', "Jenis surat '{$jenisSurat->nama}' berhasil diupdate.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);
        $nama = $jenisSurat->nama;

        $jenisSurat->delete();

        return redirect()
            ->route('jenis-surat.index')
            ->with('success', "Jenis surat '{$nama}' berhasil dihapus.");
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore($id)
    {
        $jenisSurat = JenisSurat::onlyTrashed()->findOrFail($id);
        $jenisSurat->restore();

        return redirect()
            ->route('jenis-surat.index')
            ->with('success', "Jenis surat '{$jenisSurat->nama}' berhasil dipulihkan.");
    }

    /**
     * Toggle active status.
     */
    public function toggleActive($id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);
        $jenisSurat->update([
            'is_active' => !$jenisSurat->is_active
        ]);

        $status = $jenisSurat->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()
            ->back()
            ->with('success', "Jenis surat '{$jenisSurat->nama}' berhasil {$status}.");
    }
}
