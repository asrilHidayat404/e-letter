<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\JenisSuratAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JenisSuratAttributeController extends Controller
{
    /**
     * Display a listing of attributes for a jenis surat.
     */
    public function index($jenisSuratId)
    {

        $jenisSurat = JenisSurat::with(['attributes' => function($query) {
            $query->orderBy('order');
        }])->findOrFail($jenisSuratId);

        $attributeTypes = [
            'text' => 'Text',
            'textarea' => 'Textarea',
            'number' => 'Number',
            'date' => 'Date',
            'datetime' => 'DateTime',
            'time' => 'Time',
            'email' => 'Email',
            'phone' => 'Phone',
            'url' => 'URL',
            'select' => 'Select Dropdown',
            'checkbox' => 'Checkbox',
            'radio' => 'Radio Button',
            'file' => 'File Upload',
            'image' => 'Image Upload',
            'color' => 'Color Picker',
        ];

        return view('jenis-surat.attributes.index', compact('jenisSurat', 'attributeTypes'));
    }

    /**
     * Store a newly created attribute.
     */
public function store(Request $request, $jenisSuratId)
{
    $jenisSurat = JenisSurat::findOrFail($jenisSuratId);

    // ⭐ HAPUS validasi boolean untuk checkbox
    $validator = Validator::make($request->all(), [
        'key' => 'required|string|max:50|alpha_dash|unique:jenis_surat_attributes,key,NULL,id,jenis_surat_id,' . $jenisSuratId,
        'label' => 'required|string|max:100',
        'type' => 'required|in:text,textarea,number,date,datetime,time,email,phone,url,select,checkbox,radio,file,image,color',
        // 'is_required' => 'boolean', // ⭐ HAPUS
        'options' => 'nullable|json',
        'default_value' => 'nullable|string|max:255',
        'placeholder' => 'nullable|string|max:255',
        'help_text' => 'nullable|string',
        'order' => 'nullable|integer|min:0',
        // 'is_show_in_table' => 'boolean', // ⭐ HAPUS
        // 'is_show_in_form' => 'boolean', // ⭐ HAPUS
        // 'is_show_in_surat' => 'boolean', // ⭐ HAPUS
    ], [
        'key.required' => 'Key atribut wajib diisi.',
        'key.unique' => 'Key sudah digunakan untuk jenis surat ini.',
        'key.alpha_dash' => 'Key hanya boleh huruf, angka, underscore, dan dash.',
        'label.required' => 'Label atribut wajib diisi.',
        'type.required' => 'Tipe atribut wajib dipilih.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    // Validasi options untuk select, checkbox, radio
    if (in_array($request->type, ['select', 'checkbox', 'radio'])) {
        $options = json_decode($request->options, true);
        if (empty($options) || !is_array($options)) {
            return redirect()->back()
                ->with('error', 'Untuk tipe ' . $request->type . ', options harus diisi dengan format JSON array.')
                ->withInput();
        }
    }

    // Cek order terakhir
    $lastOrder = $jenisSurat->attributes()->max('order') ?? 0;
    $order = $request->order ?? $lastOrder + 1;

    if ($order <= $lastOrder) {
        JenisSuratAttribute::where('jenis_surat_id', $jenisSuratId)
            ->where('order', '>=', $order)
            ->increment('order');
    }

    // ⭐ Konversi: jika 'on' atau ada maka true
    $isRequired = $request->has('is_required') && $request->input('is_required') === 'on';
    $isShowInTable = $request->has('is_show_in_table') && $request->input('is_show_in_table') === 'on';
    $isShowInForm = $request->has('is_show_in_form') && $request->input('is_show_in_form') === 'on';
    $isShowInSurat = $request->has('is_show_in_surat') && $request->input('is_show_in_surat') === 'on';

    $attribute = $jenisSurat->attributes()->create([
        'key' => strtolower($request->key),
        'label' => $request->label,
        'type' => $request->type,
        'is_required' => $isRequired,
        'options' => $request->options ? json_decode($request->options, true) : null,
        'default_value' => $request->default_value,
        'placeholder' => $request->placeholder,
        'help_text' => $request->help_text,
        'order' => $order,
        'is_show_in_table' => $isShowInTable,
        'is_show_in_form' => $isShowInForm,
        'is_show_in_surat' => $isShowInSurat,
    ]);

    return redirect()
        ->route('jenis-surat.attributes.index', $jenisSuratId)
        ->with('success', "Atribut '{$attribute->label}' berhasil ditambahkan.");
}

    /**
     * Update the specified attribute.
     */
    public function update(Request $request, $jenisSuratId, $attributeId)
    {
        $jenisSurat = JenisSurat::findOrFail($jenisSuratId);
        $attribute = JenisSuratAttribute::findOrFail($attributeId);

        $validator = Validator::make($request->all(), [
            'key' => 'required|string|max:50|alpha_dash|unique:jenis_surat_attributes,key,' . $attributeId . ',id,jenis_surat_id,' . $jenisSuratId,
            'label' => 'required|string|max:100',
            'type' => 'required|in:text,textarea,number,date,datetime,time,email,phone,url,select,checkbox,radio,file,image,color',
            'is_required' => 'boolean',
            'options' => 'nullable|json',
            'default_value' => 'nullable|string|max:255',
            'placeholder' => 'nullable|string|max:255',
            'help_text' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'is_show_in_table' => 'boolean',
            'is_show_in_form' => 'boolean',
            'is_show_in_surat' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Validasi options
        if (in_array($request->type, ['select', 'checkbox', 'radio'])) {
            $options = json_decode($request->options, true);
            if (empty($options) || !is_array($options)) {
                return redirect()->back()
                    ->with('error', 'Untuk tipe ' . $request->type . ', options harus diisi dengan format JSON array.')
                    ->withInput();
            }
        }

        // Update order jika berubah
        $oldOrder = $attribute->order;
        $newOrder = $request->order ?? $oldOrder;

        if ($newOrder != $oldOrder) {
            if ($newOrder < $oldOrder) {
                // Pindah ke atas
                JenisSuratAttribute::where('jenis_surat_id', $jenisSuratId)
                    ->whereBetween('order', [$newOrder, $oldOrder - 1])
                    ->increment('order');
            } else {
                // Pindah ke bawah
                JenisSuratAttribute::where('jenis_surat_id', $jenisSuratId)
                    ->whereBetween('order', [$oldOrder + 1, $newOrder])
                    ->decrement('order');
            }
        }

        $attribute->update([
            'key' => strtolower($request->key),
            'label' => $request->label,
            'type' => $request->type,
            'is_required' => $request->has('is_required'),
            'options' => $request->options ? json_decode($request->options, true) : null,
            'default_value' => $request->default_value,
            'placeholder' => $request->placeholder,
            'help_text' => $request->help_text,
            'order' => $newOrder,
            'is_show_in_table' => $request->has('is_show_in_table'),
            'is_show_in_form' => $request->has('is_show_in_form'),
            'is_show_in_surat' => $request->has('is_show_in_surat'),
        ]);

        return redirect()
            ->route('jenis-surat.attributes.index', $jenisSuratId)
            ->with('success', "Atribut '{$attribute->label}' berhasil diupdate.");
    }

    /**
     * Remove the specified attribute.
     */
    public function destroy($jenisSuratId, $attributeId)
    {
        $attribute = JenisSuratAttribute::findOrFail($attributeId);
        $label = $attribute->label;
        $order = $attribute->order;

        // Reorder setelah hapus
        JenisSuratAttribute::where('jenis_surat_id', $jenisSuratId)
            ->where('order', '>', $order)
            ->decrement('order');

        $attribute->delete();

        return redirect()
            ->route('jenis-surat.attributes.index', $jenisSuratId)
            ->with('success', "Atribut '{$label}' berhasil dihapus.");
    }

    /**
     * Toggle show in form.
     */
    public function toggleForm($jenisSuratId, $attributeId)
    {
        $attribute = JenisSuratAttribute::findOrFail($attributeId);
        $attribute->update([
            'is_show_in_form' => !$attribute->is_show_in_form
        ]);

        $status = $attribute->is_show_in_form ? 'ditampilkan' : 'disembunyikan';
        return redirect()->back()
            ->with('success', "Atribut '{$attribute->label}' {$status} di form.");
    }

    /**
     * Toggle show in surat.
     */
    public function toggleSurat($jenisSuratId, $attributeId)
    {
        $attribute = JenisSuratAttribute::findOrFail($attributeId);
        $attribute->update([
            'is_show_in_surat' => !$attribute->is_show_in_surat
        ]);

        $status = $attribute->is_show_in_surat ? 'ditampilkan' : 'disembunyikan';
        return redirect()->back()
            ->with('success', "Atribut '{$attribute->label}' {$status} di surat.");
    }
}
