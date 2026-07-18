<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* .login-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        } */

        .card-shadow {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .social-btn {
            transition: all 0.3s ease;
        }

        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .toggle-panel {
            transition: all 0.3s ease;
        }

        .toggle-panel:hover {
            transform: scale(1.02);
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen login-container flex items-center justify-center p-4">
        <!-- Main Card Container -->
        <div class="w-full max-w-5xl bg-white rounded-2xl card-shadow overflow-hidden">
            <div class="flex flex-col md:flex-row">

                <!-- Left Side - Sign In Form -->
                <div class="w-full md:w-1/2 p-8 md:p-12">
                    <div class="max-w-sm mx-auto">
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">Sign in</h2>



                        <form method="POST" action="{{ route('login') }}" class="space-y-5">
                            @csrf

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input id="email" name="email" type="email" :value="old('email')" required
                                    autofocus
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                    placeholder="Masukkan email Anda">
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password"
                                    class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                                <input id="password" name="password" type="password" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                    placeholder="Masukkan password Anda">
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            {{-- <!-- Forgot Password -->
                            <div class="text-right">
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}"
                                        class="text-sm text-indigo-600 hover:text-indigo-500">
                                        Lupa kata sandi anda?
                                    </a>
                                @endif
                            </div> --}}

                            <!-- Submit Button -->
                            <button type="submit"
                                class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition transform hover:scale-[1.02]">
                                SIGN IN
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Side - Sign Up Panel -->
                <div
                    class="w-full hidden md:w-1/2 bg-gradient-to-br from-indigo-600 to-purple-700 p-8 md:p-12 lg:flex items-center justify-center">
                    <div class="max-w-sm text-center text-white">
                        <h2 class="text-3xl font-bold mb-4">Halo, Teman!</h2>
                        <p class="text-lg mb-8 opacity-90">
                            Silahkan masuk ke akun!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
