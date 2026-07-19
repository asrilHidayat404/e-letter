<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Desa - {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .sidebar {
            transition: all 0.3s ease;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }
        }

        .user-dropdown {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .user-dropdown.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
    </style>
</head>

<body class="{{ session('theme') ?? 'light' }} font-sans antialiased bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar bg-blue-800 text-white w-64 fixed inset-y-0 left-0 z-50">
            <div class="p-4 border-b border-blue-700">
                <h1 class="text-xl font-bold">ADMIN DESA</h1>
                <p class="text-blue-200 text-sm">Web Surat Permohonan</p>
            </div>

            <nav class="mt-6">
                {{-- Untuk Admin & Staff --}}
                @if (auth()->check() && in_array(auth()->user()->role->role_name, ['admin', 'staff']))
                    {{-- Dashboard Admin/Staff --}}
                    <a href="{{ route('dashboard') }}"
                        class="block px-4 py-3 text-sm font-medium transition-colors duration-200
                  {{ request()->routeIs('dashboard') &&
                  !request()->routeIs('dashboard.pengajuan.index') &&
                  !request()->routeIs('dashboard.manajemen.user')
                      ? 'bg-blue-700 text-white border-r-4 border-blue-400'
                      : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard
                        </div>
                    </a>



                    {{-- Manajemen User (khusus Admin) --}}
                    @can('admin')
                        <a href="{{ route('dashboard.manajemen.user') }}"
                            class="block px-4 py-3 text-sm font-medium transition-colors duration-200 mt-1
                      {{ request()->routeIs('dashboard.manajemen.user')
                          ? 'bg-blue-700 text-white border-r-4 border-blue-400'
                          : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                Manajemen User
                            </div>
                        </a>
                    @endcan
                @endif

                {{-- Untuk Masyarakat --}}
                @can('masyarakat')
                    {{-- Dashboard Masyarakat --}}
                    <a href="{{ route('dashboard') }}"
                        class="block px-4 py-3 text-sm font-medium transition-colors duration-200
                  {{ request()->routeIs('dashboard') && !request()->routeIs('pengajuan.create')
                      ? 'bg-blue-700 text-white border-r-4 border-blue-400'
                      : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard
                        </div>
                    </a>

                    {{-- Ajukan Permohonan --}}
                    <a href="{{ route('pengajuan.create') }}"
                        class="block px-4 py-3 text-sm font-medium transition-colors duration-200 mt-1
                  {{ request()->routeIs('pengajuan.create') || request()->routeIs('pengajuan.store')
                      ? 'bg-blue-700 text-white border-r-4 border-blue-400'
                      : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Ajukan Permohonan
                        </div>
                    </a>
                @endcan
                {{-- Daftar Pengajuan Permohonan --}}
                <a href="{{ route('dashboard.pengajuan.index') }}"
                    class="block px-4 py-3 text-sm font-medium transition-colors duration-200 mt-1
                  {{ request()->routeIs('dashboard.pengajuan.index') || request()->routeIs('update-status-surat')
                      ? 'bg-blue-700 text-white border-r-4 border-blue-400'
                      : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Daftar Pengajuan
                    </div>
                </a>
                {{-- </nav> --}}
                {{--
                <a href="{{ route('data-master') }}"
                   class="block px-4 py-3 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('data-master') ? 'bg-blue-700 text-white border-r-4 border-blue-400' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                    Data Master
                </a>

                <a href="{{ route('surat') }}"
                   class="block px-4 py-3 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('surat.*') ? 'bg-blue-700 text-white border-r-4 border-blue-400' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                    Surat
                </a>

                <a href="{{ route('waktu-pelayanan') }}"
                   class="block px-4 py-3 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('waktu-pelayanan') ? 'bg-blue-700 text-white border-r-4 border-blue-400' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                    Waktu Pelayanan
                </a>

                <a href="{{ route('prosedur') }}"
                   class="block px-4 py-3 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('prosedur') ? 'bg-blue-700 text-white border-r-4 border-blue-400' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                    Prosedur
                </a> --}}
                @if (Auth::user()->role->role_name == 'staff')
                    <a href="{{ route('settings.index') }}"
                        class="block px-4 py-3 text-sm font-medium transition-colors duration-200 mt-1
                      {{ request()->routeIs('settings')
                          ? 'bg-blue-700 text-white border-r-4 border-blue-400'
                          : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Setting
                        </div>
                    </a>
                @endif
                @if (Auth::user()->role->role_name == 'staff')
                    <a href="{{ route('dashboard.surat.template') }}"
                        class="block px-4 py-3 text-sm font-medium transition-colors duration-200 mt-1
                      {{ request()->routeIs('settings')
                          ? 'bg-blue-700 text-white border-r-4 border-blue-400'
                          : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Template Surat
                        </div>
                    </a>
                @endif


                @can('admin')
                    <a href="{{ route('dashboard.log-activity') }}"
                        class="block px-4 py-3 text-sm font-medium transition-colors duration-200 mt-1
                      {{ request()->routeIs('dashboard.log-activity')
                          ? 'bg-blue-700 text-white border-r-4 border-blue-400'
                          : 'text-blue-200 hover:bg-blue-700 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Log Activity
                        </div>
                    </a>
                @endcan
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 ml-0 lg:ml-64 transition-all duration-300">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <button id="mobile-menu-button" class="lg:hidden mr-4 text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <h2 class="text-lg font-semibold text-gray-800">{{ $header ?? 'Dashboard' }}</h2>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Search -->
                        <div class="relative">
                            <input type="text" placeholder="Search..."
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- User Menu -->
                        <div class="relative">
                            <button id="user-menu-button"
                                class="flex items-center space-x-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-lg p-1">
                                <div
                                    class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white font-semibold">
                                    A
                                </div>
                                <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200" id="user-menu-arrow"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="user-dropdown"
                                class="user-dropdown absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->role->role_name }}
                                    </p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                </div>

                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                    Profil Saya
                                </a>

                                <a href="#"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Pengaturan
                                </a>

                                <div class="border-t border-gray-100 my-1"></div>

                                <!-- Logout Form -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-gray-100 transition-colors">
                                        <svg class="w-4 h-4 mr-3 text-red-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                            </path>
                                        </svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>

    <script>
        // Mobile menu functionality
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileOverlay = document.getElementById('mobile-overlay');
        const sidebar = document.querySelector('.sidebar');

        mobileMenuButton.addEventListener('click', () => {
            sidebar.classList.toggle('mobile-open');
            mobileOverlay.classList.toggle('hidden');
        });

        mobileOverlay.addEventListener('click', () => {
            sidebar.classList.remove('mobile-open');
            mobileOverlay.classList.add('hidden');
        });

        // User dropdown functionality
        const userMenuButton = document.getElementById('user-menu-button');
        const userDropdown = document.getElementById('user-dropdown');
        const userMenuArrow = document.getElementById('user-menu-arrow');

        let isDropdownOpen = false;

        userMenuButton.addEventListener('click', (e) => {
            e.stopPropagation();
            isDropdownOpen = !isDropdownOpen;

            if (isDropdownOpen) {
                userDropdown.classList.add('open');
                userMenuArrow.style.transform = 'rotate(180deg)';
            } else {
                userDropdown.classList.remove('open');
                userMenuArrow.style.transform = 'rotate(0deg)';
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!userMenuButton.contains(e.target) && !userDropdown.contains(e.target)) {
                userDropdown.classList.remove('open');
                userMenuArrow.style.transform = 'rotate(0deg)';
                isDropdownOpen = false;
            }
        });

        // Close dropdown on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isDropdownOpen) {
                userDropdown.classList.remove('open');
                userMenuArrow.style.transform = 'rotate(0deg)';
                isDropdownOpen = false;
            }
        });

        // Close mobile menu on resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('mobile-open');
                mobileOverlay.classList.add('hidden');
            }
        });
    </script>
</body>

</html>
