{{-- resources/views/admin/jenis-surat/create.blade.php --}}
<x-app-layout header="➕ Tambah Jenis Surat">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center justify-between py-4">
            <p class="text-sm text-gray-600">Tambahkan jenis surat baru</p>
            <a href="{{ route('jenis-surat.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="w-4 h-4 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
        </div>

        <!-- Error Alert -->
        @if($errors->any())
            <div class="relative px-4 py-3 mb-4 text-red-700 bg-red-100 border border-red-400 rounded" role="alert">
                <strong class="font-bold">Terjadi kesalahan!</strong>
                <ul class="mt-1 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <form action="{{ route('jenis-surat.store') }}" method="POST">
                    @csrf

                    <!-- Row: Kode & Nama -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Kode <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="kode"
                                   class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('kode') border-red-500 @enderror"
                                   value="{{ old('kode') }}"
                                   placeholder="Contoh: SKM, SKP, SKU" required>
                            <p class="mt-1 text-xs text-gray-500">Kode unik untuk jenis surat (huruf kapital, max 50 karakter)</p>
                            @error('kode')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Nama <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="nama"
                                   class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('nama') border-red-500 @enderror"
                                   value="{{ old('nama') }}"
                                   placeholder="Contoh: Surat Keterangan Kematian" required>
                            @error('nama')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Row: Icon & Warna -->
                    <div class="grid grid-cols-1 gap-6 mt-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Icon</label>
                            <div class="flex mt-1 rounded-md shadow-sm">
                                <span class="inline-flex items-center px-3 text-gray-500 border border-r-0 border-gray-300 rounded-l-md bg-gray-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"></path>
                                    </svg>
                                </span>
                                <input type="text" name="icon"
                                       class="block w-full px-3 py-2 border border-gray-300 rounded-r-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('icon') border-red-500 @enderror"
                                       value="{{ old('icon') }}"
                                       placeholder="fas fa-file-alt">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Font Awesome icon (contoh: fas fa-file-alt)</p>
                            @error('icon')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Warna</label>
                            <div class="flex items-center gap-3 mt-1">
                                <input type="color" name="warna"
                                       class="block w-20 h-10 border border-gray-300 rounded-md shadow-sm cursor-pointer focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('warna') border-red-500 @enderror"
                                       value="{{ old('warna', '#0d6efd') }}">
                                <span class="text-sm text-gray-500">Pilih warna untuk badge/kode</span>
                            </div>
                            @error('warna')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea name="deskripsi"
                                  class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('deskripsi') border-red-500 @enderror"
                                  rows="3"
                                  placeholder="Deskripsi singkat tentang jenis surat ini">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status Switch -->
                    <div class="mt-6">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active"
                                   id="is_active"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">Aktif</label>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Nonaktifkan jika jenis surat tidak digunakan</p>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3 mt-8">
                        <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="w-4 h-4 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                            </svg>
                            Simpan
                        </button>
                        <a href="{{ route('jenis-surat.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
