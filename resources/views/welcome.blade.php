<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Surat Permohonan Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html {
            scroll-behavior: smooth;
        }

        /* Optional: Tambahkan offset untuk header sticky */
        section {
            scroll-margin-top: 80px;
            /* Sesuaikan dengan tinggi header */
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Hero Background dengan overlay gelap */
        .hero-section {
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('/image/bg-home.jpg');
            background-size: contain;
            background-position: center;
            background-attachment: fixed;
        }

        /* Efek hover untuk card */
        .desa-card {
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }

        .desa-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #3b82f6;
        }

        /* Animasi scroll */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            animation: reveal 1s ease forwards;
        }

        @keyframes reveal {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo dan Nama -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-800">SIPANDU <span class="text-blue-600">DESA</span></h1>
                </div>

                <!-- Navigation -->
                <nav>
                    <ul class="flex items-center space-x-8">
                        <li>
                            <a href="#"
                                class="text-gray-700 hover:text-blue-600 font-medium transition">Beranda</a>
                        </li>
                        <li>
                            <a href="#profil" class="text-gray-700 hover:text-blue-600 font-medium transition">Profil
                                Desa</a>
                        </li>
                        {{-- <li>
                            <a href="/format" class="text-gray-700 hover:text-blue-600 font-medium transition">Format
                                Surat</a>
                        </li> --}}
                        <li>
                            <a href="{{ route('login') }}"
                                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                                Masuk
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section min-h-screen flex items-center">
        <div class="container mx-auto px-6 text-center">
            <div class="max-w-4xl mx-auto">
                <!-- Badge -->
                <span class="inline-block bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-medium mb-6">
                    Sistem Informasi Pelayanan Desa
                </span>

                <!-- Judul -->
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    Layanan Surat Desa<br>Lebih Mudah & Cepat
                </h1>

                <!-- Deskripsi -->
                <p class="text-xl text-gray-200 mb-8 max-w-2xl mx-auto">
                    Ajukan permohonan surat secara online tanpa harus datang ke kantor desa.
                    Proses cepat, transparan, dan terintegrasi.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}"
                        class="bg-blue-600 text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-blue-700 transition shadow-lg">
                        Daftar Sekarang
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-16 text-white">
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-1">500+</div>
                        <div class="text-sm text-gray-300">Surat Terbit</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-1">5</div>
                        <div class="text-sm text-gray-300">Desa Aktif</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-1">24/7</div>
                        <div class="text-sm text-gray-300">Layanan Online</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Profil Desa Section -->
    <section id="profil" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <!-- Header Section -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">PROFIL DESA</span>
                <h2 class="text-4xl font-bold text-gray-800 mt-2 mb-4">Desa Binaan Kami</h2>
                <p class="text-gray-600 text-lg">
                    Beberapa desa yang telah bergabung dan menggunakan sistem pelayanan surat online
                </p>
            </div>

            <!-- Desa Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Desa 1 -->
                <div class="desa-card bg-white rounded-xl overflow-hidden shadow-md">
                    <div class="h-48 bg-gray-200 relative">
                        <img src="https://images.unsplash.com/photo-1582561424767-d9e3f6b8d6b9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Desa Sukamaju" class="w-full h-full object-cover">
                        <div
                            class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                            Aktif
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                <span class="text-blue-600 font-bold text-xl">SM</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Desa Sukamaju</h3>
                                <p class="text-sm text-gray-500">Kec. Sukajaya, Kab. Bandung</p>
                            </div>
                        </div>

                        <div class="space-y-3 mb-4">
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="text-gray-600">Kepala Desa: H. Ahmad Suherman</span>
                            </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-gray-600">Jl. Raya Desa No. 45, Sukamaju</span>
                            </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span class="text-gray-600">(022) 1234-5678</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4 mt-4">
                            <div class="flex justify-between items-center">
                                <div class="text-sm">
                                    <span class="text-gray-500">Jumlah Penduduk:</span>
                                    <span class="font-semibold text-gray-800 ml-1">5.234 Jiwa</span>
                                </div>
                                <a href="#"
                                    class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center">
                                    Detail
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Desa 2 -->
                <div class="desa-card bg-white rounded-xl overflow-hidden shadow-md">
                    <div class="h-48 bg-gray-200 relative">
                        <img src="https://images.unsplash.com/photo-1582562124811-c09040d0a901?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Desa Mekarwangi" class="w-full h-full object-cover">
                        <div
                            class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                            Aktif
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                <span class="text-green-600 font-bold text-xl">MW</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Desa Mekarwangi</h3>
                                <p class="text-sm text-gray-500">Kec. Cipanas, Kab. Lebak</p>
                            </div>
                        </div>

                        <div class="space-y-3 mb-4">
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="text-gray-600">Kepala Desa: Ibu Siti Aminah</span>
                            </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-gray-600">Jl. Raya Mekarwangi No. 12</span>
                            </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span class="text-gray-600">(0252) 8765-4321</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4 mt-4">
                            <div class="flex justify-between items-center">
                                <div class="text-sm">
                                    <span class="text-gray-500">Jumlah Penduduk:</span>
                                    <span class="font-semibold text-gray-800 ml-1">3.876 Jiwa</span>
                                </div>
                                <a href="#"
                                    class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center">
                                    Detail
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Desa 3 -->
                <div class="desa-card bg-white rounded-xl overflow-hidden shadow-md">
                    <div class="h-48 bg-gray-200 relative">
                        <img src="https://images.unsplash.com/photo-1582562130708-6c3a4d2d2d2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Desa Cikole" class="w-full h-full object-cover">
                        <div
                            class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                            Aktif
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                                <span class="text-purple-600 font-bold text-xl">CK</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Desa Cikole</h3>
                                <p class="text-sm text-gray-500">Kec. Lembang, Kab. Bandung Barat</p>
                            </div>
                        </div>

                        <div class="space-y-3 mb-4">
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="text-gray-600">Kepala Desa: Bapak Dedi Kurniawan</span>
                            </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-gray-600">Jl. Raya Tangkuban Perahu No. 78</span>
                            </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span class="text-gray-600">(022) 2468-1357</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4 mt-4">
                            <div class="flex justify-between items-center">
                                <div class="text-sm">
                                    <span class="text-gray-500">Jumlah Penduduk:</span>
                                    <span class="font-semibold text-gray-800 ml-1">4.512 Jiwa</span>
                                </div>
                                <a href="#"
                                    class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center">
                                    Detail
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="text-center mt-16">
                <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
                    Lihat Semua Desa Binaan
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h4 class="text-lg font-semibold mb-4">SIPANDU DESA</h4>
                    <p class="text-sm text-gray-400">Sistem Informasi Pelayanan Surat Desa yang memudahkan masyarakat
                        dalam mengurus administrasi surat secara online.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Link Cepat</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="#profil" class="hover:text-white transition">Profil Desa</a></li>
                        {{-- <li><a href="/format" class="hover:text-white transition">Format Surat</a></li> --}}
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>Email: info@sipandudesa.go.id</li>
                        <li>Telp: (021) 1234-5678</li>
                        <li>WhatsApp: 0812-3456-7890</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Lokasi</h4>
                    <p class="text-sm text-gray-400">
                        Jl. Raya Pemerintahan No. 1<br>
                        Kec. Cibiru, Kota Bandung<br>
                        Jawa Barat 40293
                    </p>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
                <p>&copy; 2026 SIPANDU DESA. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>
