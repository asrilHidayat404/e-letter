<x-app-layout header="Data Waktu Pelayanan Surat Pengajuan">
    <style>
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .animate-float { animation: float 3s ease-in-out infinite; }
        .dynamic-field-group { transition: all 0.3s ease; }
        .dynamic-field-group.hidden { display: none; }
    </style>

    <div class="py-6">
        <div class="mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="p-3 mb-4 text-green-700 bg-green-100 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <h3 class="mb-4 text-3xl font-semibold text-center">
                Form Pengajuan Permohonan Surat
            </h3>

            <div class="grid items-center justify-center grid-cols-1 bg-white lg:grid-cols-2">
                <img src="{{ asset('image/cs2.png') }}" alt="" class="hidden lg:inline-block animate-float">

                <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data"
                    class="p-6 bg-white rounded shadow">

                    @csrf

                    {{-- Nama --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Nama Lengkap</label>
                        <input type="text" name="nama" class="w-full px-3 py-2 border rounded"
                            value="{{ old('nama') }}">
                        @error('nama')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">No. Telepon</label>
                        <input type="text" name="telepon" class="w-full px-3 py-2 border rounded"
                            value="{{ old('telepon') }}">
                        @error('telepon')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- KTP --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Upload KTP</label>
                        <input type="file" name="ktp" class="w-full px-3 py-2 border rounded">
                        @error('ktp')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Surat --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Jenis Surat</label>
                        <select name="jenis_surat" id="jenis_surat" class="w-full px-3 py-2 border rounded">
                            <option value="">-- Pilih Jenis Surat --</option>
                            @foreach($jenisSurats as $js)
                                <option value="{{ $js->id }}"
                                    {{ old('jenis_surat') == $js->id ? 'selected' : '' }}>
                                    {{ $js->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_surat')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- =============================================== --}}
                    {{-- DYNAMIC FIELDS - Data Tambahan per Jenis Surat --}}
                    {{-- =============================================== --}}
                    <div id="dynamicFields" class="space-y-4">
                        <!-- Akan diisi oleh JavaScript -->
                    </div>

                    {{-- Detail --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Detail Permohonan</label>
                        <textarea name="detail_permohonan" rows="4" class="w-full px-3 py-2 border rounded">{{ old('detail_permohonan') }}</textarea>
                        @error('detail_permohonan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button class="px-6 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">
                            Ajukan Permohonan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- =============================================== --}}
    {{-- JAVASCRIPT UNTUK DYNAMIC FIELDS --}}
    {{-- =============================================== --}}
    <script>
        // ⭐ Data dari database di-passing ke JavaScript
        const jenisSuratData = @json($jenisSurats);

        // ================================================
        // RENDER DYNAMIC FIELDS
        // ================================================
        document.getElementById('jenis_surat').addEventListener('change', function() {
            const selectedId = parseInt(this.value);
            const container = document.getElementById('dynamicFields');

            // Kosongkan container
            container.innerHTML = '';

            if (!selectedId) {
                return;
            }

            // Cari jenis surat yang dipilih
            const selectedJenis = jenisSuratData.find(js => js.id === selectedId);
            if (!selectedJenis || !selectedJenis.attributes || selectedJenis.attributes.length === 0) {
                container.innerHTML = `
                    <div class="p-4 text-center text-gray-500 bg-gray-100 rounded-lg">
                        Tidak ada data tambahan untuk surat ini.
                    </div>
                `;
                return;
            }

            // Buat HTML untuk field
            let html = `
                <div class="p-4 border border-gray-200 rounded-lg bg-gray-50">
                    <h4 class="mb-3 font-semibold text-gray-700">Data Tambahan</h4>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            `;

            // ⭐ Looping attributes dari database
            selectedJenis.attributes.forEach(attr => {
                const required = attr.is_required ? '<span class="text-red-500">*</span>' : '';
                const oldValue = '{{ old("' + attr.key + '") }}';

                html += `<div>`;
                html +=
                    `<label class="block text-sm font-medium text-gray-700">${attr.label} ${required}</label>`;

                // Tampilkan help text jika ada
                if (attr.help_text) {
                    html += `<p class="mb-1 text-xs text-gray-500">${attr.help_text}</p>`;
                }

                switch (attr.type) {
                    case 'select':
                        html +=
                            `<select name="${attr.key}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">`;
                        html += `<option value="">Pilih ${attr.label}</option>`;
                        if (attr.options) {
                            if (typeof attr.options === 'string') {
                                try {
                                    const options = JSON.parse(attr.options);
                                    options.forEach(opt => {
                                        html += `<option value="${opt}">${opt}</option>`;
                                    });
                                } catch(e) {
                                    console.error('Error parsing options:', e);
                                }
                            } else if (Array.isArray(attr.options)) {
                                attr.options.forEach(opt => {
                                    html += `<option value="${opt}">${opt}</option>`;
                                });
                            }
                        }
                        html += `</select>`;
                        break;

                    case 'textarea':
                        html +=
                            `<textarea name="${attr.key}" rows="3" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="${attr.placeholder || ''}"></textarea>`;
                        break;

                    case 'number':
                        html +=
                            `<input type="number" name="${attr.key}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="${attr.placeholder || ''}">`;
                        break;

                    case 'date':
                        html +=
                            `<input type="date" name="${attr.key}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" value="${attr.default_value || ''}">`;
                        break;

                    case 'file':
                        html +=
                            `<input type="file" name="${attr.key}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">`;
                        break;

                    case 'checkbox':
                        html += `
                            <div class="flex items-center mt-1">
                                <input type="hidden" name="${attr.key}" value="0">
                                <input type="checkbox" name="${attr.key}" value="1" class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                                <span class="ml-2 text-sm text-gray-600">Centang jika ya</span>
                            </div>
                        `;
                        break;

                    case 'color':
                        html +=
                            `<input type="color" name="${attr.key}" class="w-full h-10 px-2 py-1 border rounded-lg focus:ring-2 focus:ring-blue-500" value="${attr.default_value || '#000000'}">`;
                        break;

                    default: // text, email, phone, url, time, datetime
                        const inputType = attr.type === 'email' ? 'email' :
                                        attr.type === 'phone' ? 'tel' :
                                        attr.type === 'url' ? 'url' :
                                        attr.type === 'time' ? 'time' :
                                        attr.type === 'datetime' ? 'datetime-local' :
                                        'text';
                        html +=
                            `<input required="${attr.is_required ? true :false}" type="${inputType}" name="${attr.key}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="${attr.placeholder || ''}" value="${attr.default_value || ''}">`;
                }

                html += `</div>`;
            });

            html += `
                    </div>
                </div>
            `;

            container.innerHTML = html;

            // ⭐ Isi nilai lama jika ada (dari old input)
            const oldData = @json(old());
            if (oldData) {
                document.querySelectorAll('#dynamicFields input, #dynamicFields select, #dynamicFields textarea')
                    .forEach(el => {
                        if (oldData[el.name] !== undefined && el.name) {
                            if (el.type === 'checkbox') {
                                el.checked = oldData[el.name] == 1;
                            } else {
                                el.value = oldData[el.name];
                            }
                        }
                    });
            }
        });

        // ⭐ Trigger change jika ada old value atau pre-selected
        document.addEventListener('DOMContentLoaded', function() {
            const selected = document.getElementById('jenis_surat').value;
            if (selected) {
                document.getElementById('jenis_surat').dispatchEvent(new Event('change'));
            }
        });
    </script>
</x-app-layout>
