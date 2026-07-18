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
                        <select name="jenis_surat" class="w-full border rounded px-3 py-2">
                            <option value="">-- Pilih Jenis Surat --</option>
                            <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
                            <option value="Surat Keterangan Usaha">Surat Keterangan Usaha</option>
                            <option value="Surat Pengantar Nikah">Surat Pengantar Nikah</option>
                            <option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu</option>
                        </select>

                        @error('jenis_surat')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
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

</x-app-layout>
