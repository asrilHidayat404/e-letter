<x-app-layout header="Data Waktu Pelayanan Surat Pengajuan">
    <style>
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .dynamic-field-group {
            transition: all 0.3s ease;
        }

        .dynamic-field-group.hidden {
            display: none;
        }
    </style>

    <div class="py-6">
        <div class="mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <h3 class="text-3xl font-semibold mb-4 text-center">
                Form Pengajuan Permohonan Surat
            </h3>

            <div class="grid lg:grid-cols-2 grid-cols-1 justify-center items-center bg-white">
                <img src="{{ asset('image/cs2.png') }}" alt="" class="lg:inline-block hidden animate-float">

                <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data"
                    class="bg-white p-6 rounded shadow">

                    @csrf

                    {{-- Nama --}}
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" class="w-full border rounded px-3 py-2"
                            value="{{ old('nama') }}">
                        @error('nama')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div class="mb-4">
                        <label class="block font-medium mb-1">No. Telepon</label>
                        <input type="text" name="telepon" class="w-full border rounded px-3 py-2"
                            value="{{ old('telepon') }}">
                        @error('telepon')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- KTP --}}
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Upload KTP</label>
                        <input type="file" name="ktp" class="w-full border rounded px-3 py-2">
                        @error('ktp')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Surat --}}
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Jenis Surat</label>
                        <select name="jenis_surat" id="jenis_surat" class="w-full border rounded px-3 py-2">
                            <option value="">-- Pilih Jenis Surat --</option>
                            <optgroup label="Surat Normal">
                                <option value="Surat Keterangan Kematian"
                                    {{ old('jenis_surat') == 'Surat Keterangan Kematian' ? 'selected' : '' }}>Surat
                                    Keterangan Kematian</option>
                                <option value="Surat Keterangan Penghasilan Orang Tua"
                                    {{ old('jenis_surat') == 'Surat Keterangan Penghasilan Orang Tua' ? 'selected' : '' }}>
                                    Surat Keterangan Penghasilan Orang Tua</option>
                                <option value="Surat Pengantar Pindah Antar Kabupaten/Kota atau Provinsi"
                                    {{ old('jenis_surat') == 'Surat Pengantar Pindah Antar Kabupaten/Kota atau Provinsi' ? 'selected' : '' }}>
                                    Surat Pengantar Pindah</option>
                                <option value="Surat Keterangan Pindah Kawin"
                                    {{ old('jenis_surat') == 'Surat Keterangan Pindah Kawin' ? 'selected' : '' }}>Surat
                                    Keterangan Pindah Kawin</option>
                                <option value="Surat Keterangan Usaha"
                                    {{ old('jenis_surat') == 'Surat Keterangan Usaha' ? 'selected' : '' }}>Surat
                                    Keterangan Usaha</option>
                                <option value="Surat Keterangan Ahli Waris"
                                    {{ old('jenis_surat') == 'Surat Keterangan Ahli Waris' ? 'selected' : '' }}>Surat
                                    Keterangan Ahli Waris</option>
                                <option value="Surat Keterangan Melakukan Penelitian"
                                    {{ old('jenis_surat') == 'Surat Keterangan Melakukan Penelitian' ? 'selected' : '' }}>
                                    Surat Keterangan Penelitian</option>
                                <option value="Surat Keterangan Harga Tanah"
                                    {{ old('jenis_surat') == 'Surat Keterangan Harga Tanah' ? 'selected' : '' }}>Surat
                                    Keterangan Harga Tanah</option>
                                <option value="Surat Keterangan Jual Beli Tanah"
                                    {{ old('jenis_surat') == 'Surat Keterangan Jual Beli Tanah' ? 'selected' : '' }}>
                                    Surat Keterangan Jual Beli Tanah</option>
                                <option value="Surat Persetujuan Orang Tua"
                                    {{ old('jenis_surat') == 'Surat Persetujuan Orang Tua' ? 'selected' : '' }}>Surat
                                    Persetujuan Orang Tua</option>
                                <option value="Surat Persetujuan Mempelai"
                                    {{ old('jenis_surat') == 'Surat Persetujuan Mempelai' ? 'selected' : '' }}>Surat
                                    Persetujuan Mempelai</option>
                            </optgroup>
                        </select>
                        @error('jenis_surat')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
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
                        <label class="block font-medium mb-1">Detail Permohonan</label>
                        <textarea name="detail_permohonan" rows="4" class="w-full border rounded px-3 py-2">{{ old('detail_permohonan') }}</textarea>
                        @error('detail_permohonan')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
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
        // ================================================
        // KONFIGURASI FIELD UNTUK SETIAP JENIS SURAT
        // ================================================
        const fieldConfig = {
            // ============================================
            // SURAT KETERANGAN KEMATIAN
            // ============================================
            'Surat Keterangan Kematian': {
                fields: {
                    // Data Almarhum/Almarhumah
                    nama: {
                        label: 'Nama',
                        type: 'text',
                        required: true,
                        placeholder: 'Masukkan Nama Lengkap'
                    },
                    tempat_lahir: {
                        label: 'Tempat Lahir',
                        type: 'text',
                        required: true,
                        placeholder: 'Contoh: Sumenep'
                    },
                    tanggal_lahir: {
                        label: 'Tanggal Lahir',
                        type: 'date',
                        required: true
                    },
                    nik: {
                        label: 'NIK',
                        type: 'text',
                        required: true,
                        placeholder: '16 Digit NIK',
                        maxlength: 16
                    },
                    warga_negara: {
                        label: 'Warga Negara',
                        type: 'select',
                        required: true,
                        options: ['Indonesia', 'WNA'],
                        default: 'Indonesia'
                    },
                    pekerjaan: {
                        label: 'Pekerjaan',
                        type: 'text',
                        required: true,
                        placeholder: 'Contoh: Petani/Pekebun'
                    },
                    alamat: {
                        label: 'Alamat',
                        type: 'textarea',
                        required: true,
                        placeholder: 'Dusun CAMPAKA RT 001 RW 002 Desa Campaka Kecamatan Pasongsongan Kabupaten Sumenep'
                    },

                    // Data Kematian
                    tanggal_meninggal: {
                        label: 'Tanggal Meninggal',
                        type: 'date',
                        required: true
                    },
                    hari_meninggal: {
                        label: 'Hari/Tanggal Meninggal',
                        type: 'text',
                        required: true,
                        placeholder: 'Contoh: Rabu 07-04-2024'
                    },
                    tempat_kematian: {
                        label: 'Tempat Kematian',
                        type: 'text',
                        required: true,
                        placeholder: 'Contoh: CAMPAKA'
                    },
                    sebab_meninggal: {
                        label: 'Sebab Kematian',
                        type: 'text',
                        required: true,
                        placeholder: 'Contoh: Sakit'
                    },
                    yang_melaporkan: {
                        label: 'Yang Melaporkan',
                        type: 'text',
                        required: true,
                        placeholder: 'Contoh: AH.MUKHLISH'
                    },
                    keterangan_visum: {
                        label: 'Keterangan Visum',
                        type: 'text',
                        required: false,
                        placeholder: 'Jika ada visum, isi keterangannya'
                    },
                }
            },
        };

        // ================================================
        // RENDER DYNAMIC FIELDS
        // ================================================
        document.getElementById('jenis_surat').addEventListener('change', function() {
            const selected = this.value;
            const container = document.getElementById('dynamicFields');

            // Kosongkan container
            container.innerHTML = '';

            if (!selected || !fieldConfig[selected]) {
                return;
            }

            const fields = fieldConfig[selected].fields;

            // Buat HTML untuk field
            let html = `
                <div class="p-4 border border-gray-200 rounded-lg bg-gray-50">
                    <h4 class="font-semibold text-gray-700 mb-3">Data Tambahan</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            `;

            for (const [key, config] of Object.entries(fields)) {
                const required = config.required ? '<span class="text-red-500">*</span>' : '';
                const oldValue = '{{ old("' + key + '") }}';

                html += `<div>`;
                html +=
                    `<label class="block text-sm font-medium text-gray-700">${config.label} ${required}</label>`;

                switch (config.type) {
                    case 'select':
                        html +=
                            `<select name="${key}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">`;
                        html += `<option value="">Pilih ${config.label}</option>`;
                        if (config.options) {
                            config.options.forEach(opt => {
                                html += `<option value="${opt}">${opt}</option>`;
                            });
                        }
                        html += `</select>`;
                        break;

                    case 'textarea':
                        html +=
                            `<textarea name="${key}" rows="2" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>`;
                        break;

                    case 'number':
                        html +=
                            `<input type="number" name="${key}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">`;
                        break;

                    case 'date':
                        html +=
                            `<input type="date" name="${key}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">`;
                        break;

                    default:
                        html +=
                            `<input type="text" name="${key}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">`;
                }

                html += `</div>`;
            }

            html += `
                    </div>
                </div>
            `;

            container.innerHTML = html;

            // Isi nilai lama jika ada
            const oldData = @json(old());
            if (oldData) {
                document.querySelectorAll('#dynamicFields input, #dynamicFields select, #dynamicFields textarea')
                    .forEach(el => {
                        if (oldData[el.name] !== undefined) {
                            el.value = oldData[el.name];
                        }
                    });
            }
        });

        // Trigger change jika ada old value
        document.addEventListener('DOMContentLoaded', function() {
            const selected = document.getElementById('jenis_surat').value;
            if (selected) {
                document.getElementById('jenis_surat').dispatchEvent(new Event('change'));
            }
        });
    </script>
</x-app-layout>
