{{-- resources/views/settings/index.blade.php --}}
<x-app-layout header="Pengaturan Sistem">
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-r-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-r-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">Pengaturan Sistem</h2>
                            <p class="text-sm text-gray-500 mt-1">Kelola semua pengaturan aplikasi</p>
                        </div>
                        <div class="flex gap-2">
                            <form action="{{ route('settings.reset') }}" method="POST"
                                onsubmit="return confirm('Yakin ingin mereset semua pengaturan ke default?')">
                                @csrf
                                @method('POST')
                                <button type="submit"
                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    Reset Default
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="p-6">
                        @foreach ($settings as $groupName => $groupSettings)
                            <div class="mb-8">
                                <h3 class="text-md font-semibold text-gray-800 capitalize mb-4 border-b pb-2">
                                    {{ ucfirst(str_replace('_', ' ', $groupName)) }}
                                </h3>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach ($groupSettings as $setting)
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                                {{ $setting->label }}
                                                @if ($setting->type === 'file')
                                                    <span class="text-xs text-gray-500">(Maks. 2MB)</span>
                                                @endif
                                            </label>

                                            @switch($setting->type)
                                                @case('boolean')
                                                    <div class="flex items-center mt-1">
                                                        <label class="inline-flex items-center cursor-pointer">
                                                            <input type="hidden" name="{{ $setting->key }}" value="0">
                                                            <input type="checkbox" name="{{ $setting->key }}" value="1"
                                                                {{ $setting->value ? 'checked' : '' }} class="sr-only peer">
                                                            <div
                                                                class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                                                            </div>
                                                            <span class="ms-3 text-sm font-medium text-gray-900">
                                                                {{ $setting->value ? 'Aktif' : 'Nonaktif' }}
                                                            </span>
                                                        </label>
                                                    </div>
                                                @break

                                                @case('file')
                                                    <div class="mt-1">
                                                        @if ($setting->value && Storage::disk('public')->exists($setting->value))
                                                            <div class="mb-2">
                                                                <img src="{{ Storage::url($setting->value) }}" alt="Logo"
                                                                    class="h-16 w-auto object-contain border rounded p-1">
                                                            </div>
                                                        @endif
                                                        <input type="file" name="{{ $setting->key }}" accept="image/*"
                                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                    </div>
                                                @break

                                                @case('color')
                                                    <div class="flex items-center gap-2 mt-1">
                                                        <input type="color" name="{{ $setting->key }}"
                                                            value="{{ $setting->value ?? '#3b82f6' }}"
                                                            class="w-10 h-10 border rounded cursor-pointer">
                                                        <span
                                                            class="text-sm text-gray-600">{{ $setting->value ?? '#3b82f6' }}</span>
                                                    </div>
                                                @break

                                                @case('textarea')
                                                    <textarea name="{{ $setting->key }}" rows="3"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 mt-1"
                                                        placeholder="Masukkan nilai...">{{ old($setting->key, $setting->value) }}</textarea>
                                                @break

                                                @case('number')
                                                    <input type="number" name="{{ $setting->key }}"
                                                        value="{{ old($setting->key, $setting->value) }}"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 mt-1">
                                                @break

                                                @default
                                                    <input type="text" name="{{ $setting->key }}"
                                                        value="{{ old($setting->key, $setting->value) }}"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 mt-1"
                                                        placeholder="Masukkan nilai...">
                                            @endswitch

                                            <div class="text-xs text-gray-500 mt-1">
                                                Key: <code
                                                    class="bg-gray-100 px-1 py-0.5 rounded">{{ $setting->key }}</code>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
                        <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
