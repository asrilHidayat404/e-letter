<x-app-layout header="Informasi Pelayanan Surat Pengajuan">
    <!-- Page Header -->
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8 bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800 mb-1">Informasi Pelayanan Surat</h1>
                        <p class="text-gray-600">Panduan lengkap pengajuan permohonan surat</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <span
                            class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-sm border border-blue-200">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Update: {{ now()->format('d F Y') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Info Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow transition">
                    <div class="flex items-center">
                        <div class="bg-blue-50 p-3 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Waktu Proses</p>
                            <p class="text-xl font-bold text-gray-800">1-3 Hari</p>
                            <p class="text-xs text-gray-400">Hari kerja</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow transition">
                    <div class="flex items-center">
                        <div class="bg-green-50 p-3 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Biaya</p>
                            <p class="text-xl font-bold text-gray-800">Gratis</p>
                            <p class="text-xs text-gray-400">Tidak dipungut biaya</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow transition">
                    <div class="flex items-center">
                        <div class="bg-purple-50 p-3 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Jenis Surat</p>
                            <p class="text-xl font-bold text-gray-800">4 Jenis</p>
                            <p class="text-xs text-gray-400">Sesuai kebutuhan</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow transition">
                    <div class="flex items-center">
                        <div class="bg-yellow-50 p-3 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Jam Pelayanan</p>
                            <p class="text-xl font-bold text-gray-800">08.00 - 16.00</p>
                            <p class="text-xs text-gray-400">Senin - Jumat</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left Column - Timeline & Steps (2/3 width) -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Timeline Card -->
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Alur Pengajuan Surat
                            </h2>
                        </div>
                        <div class="p-6">
                            <!-- Timeline Steps -->
                            <div class="relative">
                                <!-- Garis vertikal -->
                                <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gray-200"></div>

                                <!-- Step 1 -->
                                <div class="relative flex items-start mb-8">
                                    <div class="absolute left-4 -ml-2.5 mt-1">
                                        <div class="w-5 h-5 rounded-full bg-blue-600 border-4 border-blue-100"></div>
                                    </div>
                                    <div class="ml-16">
                                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                                            <div class="flex items-center mb-2">
                                                <span
                                                    class="bg-blue-600 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full mr-2">1</span>
                                                <h3 class="font-semibold text-gray-800">Isi Form Pengajuan</h3>
                                            </div>
                                            <p class="text-sm text-gray-600 mb-3">Lengkapi data diri dan unggah dokumen
                                                persyaratan (KTP)</p>
                                            <div class="flex items-center text-xs text-gray-500">
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Estimasi: 5-10 menit
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 2 -->
                                <div class="relative flex items-start mb-8">
                                    <div class="absolute left-4 -ml-2.5 mt-1">
                                        <div class="w-5 h-5 rounded-full bg-yellow-500 border-4 border-yellow-100">
                                        </div>
                                    </div>
                                    <div class="ml-16">
                                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                                            <div class="flex items-center mb-2">
                                                <span
                                                    class="bg-yellow-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full mr-2">2</span>
                                                <h3 class="font-semibold text-gray-800">Verifikasi Petugas</h3>
                                            </div>
                                            <p class="text-sm text-gray-600 mb-3">Petugas akan memverifikasi
                                                kelengkapan dan keabsahan dokumen</p>
                                            <div class="flex items-center text-xs text-gray-500">
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Estimasi: 1 hari kerja
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 3 -->
                                <div class="relative flex items-start mb-8">
                                    <div class="absolute left-4 -ml-2.5 mt-1">
                                        <div class="w-5 h-5 rounded-full bg-green-500 border-4 border-green-100"></div>
                                    </div>
                                    <div class="ml-16">
                                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                                            <div class="flex items-center mb-2">
                                                <span
                                                    class="bg-green-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full mr-2">3</span>
                                                <h3 class="font-semibold text-gray-800">Proses Penerbitan</h3>
                                            </div>
                                            <p class="text-sm text-gray-600 mb-3">Surat diproses dan diterbitkan oleh
                                                petugas berwenang</p>
                                            <div class="flex items-center text-xs text-gray-500">
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Estimasi: 1-2 hari kerja
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 4 -->
                                <div class="relative flex items-start">
                                    <div class="absolute left-4 -ml-2.5 mt-1">
                                        <div class="w-5 h-5 rounded-full bg-purple-500 border-4 border-purple-100">
                                        </div>
                                    </div>
                                    <div class="ml-16">
                                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                                            <div class="flex items-center mb-2">
                                                <span
                                                    class="bg-purple-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full mr-2">4</span>
                                                <h3 class="font-semibold text-gray-800">Pengambilan Surat</h3>
                                            </div>
                                            <p class="text-sm text-gray-600 mb-3">Surat siap diambil di kantor atau
                                                diunduh secara online</p>
                                            <div class="flex items-center text-xs text-gray-500">
                                                <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full">SMS
                                                    Notifikasi</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Jenis Surat Card -->
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Jenis Surat yang Tersedia
                            </h2>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-sm transition">
                                    <div class="flex items-start">
                                        <div class="bg-blue-50 p-2 rounded-lg mr-3">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-gray-800">Surat Keterangan Domisili</h3>
                                            <p class="text-xs text-gray-500 mt-1">Untuk keperluan administrasi
                                                kependudukan</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-sm transition">
                                    <div class="flex items-start">
                                        <div class="bg-green-50 p-2 rounded-lg mr-3">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-gray-800">Surat Keterangan Usaha</h3>
                                            <p class="text-xs text-gray-500 mt-1">Untuk pengajuan modal atau izin usaha
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-sm transition">
                                    <div class="flex items-start">
                                        <div class="bg-yellow-50 p-2 rounded-lg mr-3">
                                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-gray-800">Surat Pengantar Nikah</h3>
                                            <p class="text-xs text-gray-500 mt-1">Untuk pendaftaran pernikahan di KUA
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-sm transition">
                                    <div class="flex items-start">
                                        <div class="bg-red-50 p-2 rounded-lg mr-3">
                                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-gray-800">Surat Keterangan Tidak Mampu</h3>
                                            <p class="text-xs text-gray-500 mt-1">Untuk akses bantuan sosial atau
                                                keringanan biaya</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Info Sidebar (1/3 width) -->
                <div class="lg:col-span-1 space-y-6">

                    <!-- Persyaratan Card -->
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Persyaratan
                            </h2>
                        </div>
                        <div class="p-6">
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm text-gray-700">KTP asli dan fotokopi</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm text-gray-700">Kartu Keluarga (KK)</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm text-gray-700">Surat pengantar RT/RW (jika diperlukan)</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm text-gray-700">Materai Rp10.000 (untuk surat tertentu)</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm text-gray-700">Pas foto 3x4 (2 lembar)</span>
                                </li>
                            </ul>

                            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <p class="text-xs text-yellow-800 flex items-start">
                                    <svg class="w-4 h-4 mr-1 flex-shrink-0 mt-0.5" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Persyaratan dapat berbeda tergantung jenis surat yang diajukan</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Jam Pelayanan Card -->
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Jam Pelayanan
                            </h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                                    <span class="text-sm text-gray-600">Senin - Kamis</span>
                                    <span class="text-sm font-medium text-gray-800">08.00 - 15.00</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                                    <span class="text-sm text-gray-600">Jumat</span>
                                    <span class="text-sm font-medium text-gray-800">08.00 - 16.30</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Istirahat</span>
                                    <span class="text-sm font-medium text-gray-800">12.00 - 13.00</span>
                                </div>
                            </div>

                            <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-xs text-blue-800 flex items-start">
                                    <svg class="w-4 h-4 mr-1 flex-shrink-0 mt-0.5" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Pengajuan online dapat dilakukan 24 jam melalui website</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Kontak Card -->
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Kontak & Bantuan
                            </h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex items-center">
                                <div class="bg-blue-50 p-2 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Telepon</p>
                                    <p class="text-sm font-medium text-gray-800">(021) 1234-5678</p>
                                </div>
                            </div>

                            <div class="flex items-center">
                                <div class="bg-green-50 p-2 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Email</p>
                                    <p class="text-sm font-medium text-gray-800">pelayanan@desa.go.id</p>
                                </div>
                            </div>

                            <div class="flex items-center">
                                <div class="bg-yellow-50 p-2 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Alamat</p>
                                    <p class="text-sm font-medium text-gray-800">Jl. Raya Desa No. 123</p>
                                </div>
                            </div>

                            <a href="#"
                                class="block w-full text-center bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                                Hubungi Kami
                            </a>
                        </div>
                    </div>

                    <!-- FAQ Card -->
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Pertanyaan Umum
                            </h2>
                        </div>
                        <div class="p-6 space-y-3">
                            <details class="group">
                                <summary
                                    class="flex justify-between items-center cursor-pointer text-sm font-medium text-gray-700 list-none">
                                    Berapa lama proses pengajuan?
                                    <svg class="w-4 h-4 text-gray-500 group-open:rotate-180 transition" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </summary>
                                <p class="mt-2 text-xs text-gray-600">Proses pengajuan membutuhkan waktu 1-3 hari kerja
                                    setelah dokumen dinyatakan lengkap.</p>
                            </details>

                            <details class="group">
                                <summary
                                    class="flex justify-between items-center cursor-pointer text-sm font-medium text-gray-700 list-none">
                                    Apakah ada biaya?
                                    <svg class="w-4 h-4 text-gray-500 group-open:rotate-180 transition" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </summary>
                                <p class="mt-2 text-xs text-gray-600">Tidak ada biaya untuk pengajuan surat. Pelayanan
                                    kami gratis.</p>
                            </details>

                            <details class="group">
                                <summary
                                    class="flex justify-between items-center cursor-pointer text-sm font-medium text-gray-700 list-none">
                                    Bagaimana cara cek status?
                                    <svg class="w-4 h-4 text-gray-500 group-open:rotate-180 transition" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </summary>
                                <p class="mt-2 text-xs text-gray-600">Anda dapat mengecek status pengajuan melalui menu
                                    "Tracking" di dashboard atau melalui notifikasi email/SMS.</p>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
