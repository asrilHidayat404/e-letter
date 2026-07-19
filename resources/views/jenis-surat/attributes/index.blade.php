{{-- resources/views/admin/jenis-surat/attributes/index.blade.php --}}
<x-app-layout header="📋 Atribut - {{ $jenisSurat->nama }}">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex items-center justify-between py-4">
            <div>
                <p class="text-sm text-gray-600">Kelola atribut untuk jenis surat <span class="font-medium">{{ $jenisSurat->nama }}</span></p>
                <div class="mt-1">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold text-white rounded-full" style="background-color: {{ $jenisSurat->warna }};">
                        {{ $jenisSurat->kode }}
                    </span>
                </div>
            </div>
            <a href="{{ route('jenis-surat.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">
                <svg class="w-4 h-4 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
        </div>

        @if(session('success'))
            <div class="relative px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="relative px-4 py-3 mb-4 text-red-700 bg-red-100 border border-red-400 rounded">
                {{ session('error') }}
            </div>
        @endif

        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Atribut
                </button>
            </div>
            <div class="overflow-x-auto">
                @if($jenisSurat->attributes->count() > 0)
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">#</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Key</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Label</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-center text-gray-500 uppercase">Tipe</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-center text-gray-500 uppercase">Required</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-center text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($jenisSurat->attributes as $attr)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-mono text-sm text-gray-900">{{ $attr->key }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $attr->label }}</td>
                                <td class="px-6 py-4 text-sm text-center">
                                    <span class="px-2 py-1 text-xs text-white bg-gray-500 rounded-full">{{ $attr->type_label }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-center">
                                    @if($attr->is_required)
                                        <span class="px-2 py-1 text-xs text-white bg-red-500 rounded-full">Required</span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-center">
                                    <button onclick="openEditModal(
    {{ $attr->toJson() }},
    '{{ route('jenis-surat.attributes.update', [$jenisSurat->id, $attr->id]) }}'
)" class="mr-2 text-blue-600 hover:text-blue-800">
    Edit
</button>
                                    <form action="{{ route('jenis-surat.attributes.destroy', [$jenisSurat->id, $attr->id]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Yakin hapus atribut {{ $attr->label }}?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="py-12 text-center">
                        <p class="text-gray-500">Belum ada atribut untuk jenis surat ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ⭐ MODAL TAMBAH -->
    <div id="modalTambah" class="fixed inset-0 z-50 hidden" style="background: rgba(0,0,0,0.5);">
        @if($errors->any())
    <div class="relative px-4 py-3 mb-4 text-red-700 bg-red-100 border border-red-400 rounded">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="w-full max-w-2xl bg-white rounded-lg shadow-xl">
                <div class="flex items-center justify-between p-4 border-b">
                    <h3 class="text-lg font-medium">Tambah Atribut</h3>
                    <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form action="{{ route('jenis-surat.attributes.store', $jenisSurat->id) }}" method="POST" class="p-4">
                    @csrf
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Key <span class="text-red-600">*</span></label>
                            <input type="text" name="key" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="nama_lengkap" required>
                            <p class="mt-1 text-xs text-gray-500">Hanya huruf, angka, underscore</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Label <span class="text-red-600">*</span></label>
                            <input type="text" name="label" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Nama Lengkap" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Tipe <span class="text-red-600">*</span></label>
                        <select name="type" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            @foreach($attributeTypes as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Options (JSON)</label>
                        <textarea name="options" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" rows="2" placeholder='["Pilihan 1", "Pilihan 2", "Pilihan 3"]'></textarea>
                        <p class="mt-1 text-xs text-gray-500">Untuk tipe select, checkbox, radio</p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 mt-4 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Default Value</label>
                            <input type="text" name="default_value" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Order</label>
                            <input type="number" name="order" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" min="0" value="{{ $jenisSurat->attributes->count() + 1 }}">
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Placeholder</label>
                        <input type="text" name="placeholder" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Help Text</label>
                        <input type="text" name="help_text" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_required" id="is_required" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                            <label for="is_required" class="ml-2 text-sm text-gray-700">Required</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_show_in_form" id="is_show_in_form" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                            <label for="is_show_in_form" class="ml-2 text-sm text-gray-700">Tampil di Form</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_show_in_surat" id="is_show_in_surat" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                            <label for="is_show_in_surat" class="ml-2 text-sm text-gray-700">Tampil di Surat</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_show_in_table" id="is_show_in_table" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                            <label for="is_show_in_table" class="ml-2 text-sm text-gray-700">Tampil di Tabel</label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ⭐ MODAL EDIT -->
    <div id="modalEdit" class="fixed inset-0 z-50 hidden" style="background: rgba(0,0,0,0.5);">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="w-full max-w-2xl bg-white rounded-lg shadow-xl">
                <div class="flex items-center justify-between p-4 border-b">
                    <h3 class="text-lg font-medium">Edit Atribut</h3>
                    <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-gray-400 hover:text-gray-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="formEdit" action="" method="POST" class="p-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_attribute_id" name="attribute_id">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Key <span class="text-red-600">*</span></label>
                            <input type="text" id="edit_key" name="key" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Label <span class="text-red-600">*</span></label>
                            <input type="text" id="edit_label" name="label" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Tipe <span class="text-red-600">*</span></label>
                        <select id="edit_type" name="type" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            @foreach($attributeTypes as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Options (JSON)</label>
                        <textarea id="edit_options" name="options" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" rows="2"></textarea>
                    </div>

                    <div class="grid grid-cols-1 gap-4 mt-4 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Default Value</label>
                            <input type="text" id="edit_default_value" name="default_value" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Order</label>
                            <input type="number" id="edit_order" name="order" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" min="0">
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Placeholder</label>
                        <input type="text" id="edit_placeholder" name="placeholder" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Help Text</label>
                        <input type="text" id="edit_help_text" name="help_text" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div class="flex items-center">
                            <input type="checkbox" id="edit_is_required" name="is_required" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="edit_is_required" class="ml-2 text-sm text-gray-700">Required</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="edit_is_show_in_form" name="is_show_in_form" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="edit_is_show_in_form" class="ml-2 text-sm text-gray-700">Tampil di Form</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="edit_is_show_in_surat" name="is_show_in_surat" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="edit_is_show_in_surat" class="ml-2 text-sm text-gray-700">Tampil di Surat</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="edit_is_show_in_table" name="is_show_in_table" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="edit_is_show_in_table" class="ml-2 text-sm text-gray-700">Tampil di Tabel</label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

   <script>
    function openEditModal(attribute, updateUrl) {
        const modal = document.getElementById('modalEdit');
        modal.classList.remove('hidden');

        // Isi form dengan data attribute
        document.getElementById('edit_attribute_id').value = attribute.id;
        document.getElementById('edit_key').value = attribute.key;
        document.getElementById('edit_label').value = attribute.label;
        document.getElementById('edit_type').value = attribute.type;
        document.getElementById('edit_is_required').checked = attribute.is_required ? true : false;
        document.getElementById('edit_options').value = attribute.options ? JSON.stringify(attribute.options) : '';
        document.getElementById('edit_default_value').value = attribute.default_value || '';
        document.getElementById('edit_placeholder').value = attribute.placeholder || '';
        document.getElementById('edit_help_text').value = attribute.help_text || '';
        document.getElementById('edit_order').value = attribute.order || 0;
        document.getElementById('edit_is_show_in_form').checked = attribute.is_show_in_form !== undefined ? attribute.is_show_in_form : true;
        document.getElementById('edit_is_show_in_surat').checked = attribute.is_show_in_surat !== undefined ? attribute.is_show_in_surat : true;
        document.getElementById('edit_is_show_in_table').checked = attribute.is_show_in_table !== undefined ? attribute.is_show_in_table : true;

        // Set action form
        document.getElementById('formEdit').action = updateUrl;
    }

    // Tutup modal saat klik di luar
    document.addEventListener('click', function(event) {
        if (event.target.id === 'modalTambah' || event.target.id === 'modalEdit') {
            event.target.classList.add('hidden');
        }
    });
</script>
</x-app-layout>
