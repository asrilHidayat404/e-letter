{{-- resources/views/settings/template/edit.blade.php --}}
<x-app-layout header="Edit Template Surat">
    <style>
        .editor-toolbar-info {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 12px;
        }

        .editor-toolbar-info code {
            background: #e2e8f0;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .tox-tinymce {
            border-radius: 8px !important;
        }

        .form-label {
            font-weight: 500;
            color: #374151;
        }
    </style>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex items-center gap-3 mb-6">
                <a href="{{ route('dashboard.surat.template') }}" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="text-2xl font-bold text-gray-800">Edit Template Surat</h1>
                <span class="px-3 py-1 text-sm text-gray-500 bg-gray-100 rounded-full">Editor Word</span>
                <span
                    class="px-3 py-1 text-sm text-blue-700 bg-blue-100 rounded-full">{{ $template->jenis_surat }}</span>
            </div>

            @if ($errors->any())
                <div class="p-4 mb-4 text-red-700 bg-red-100 border-l-4 border-red-500 rounded-r-lg">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Card Form -->
            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        <h2 class="font-semibold text-gray-800">Edit Template Surat</h2>
                    </div>
                </div>

                <div class="p-6">
                    <form id="templateForm" action="{{ route('dashboard.template.update', $template->id) }}"
                        method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Informasi Dasar -->
                        <div class="grid grid-cols-1 gap-4 mb-4 md:grid-cols-2">
                            <div>
                                <label class="block mb-1 text-sm font-medium text-gray-700">
                                    Jenis Surat <span class="text-red-500">*</span>
                                </label>
                                <select name="jenis_surat" id="jenisSurat"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="{{ $jenisSurat->id }}" @readonly(true)
                                           selected>
                                            {{ $jenisSurat->nama }}
                                        </option>
                                </select>
                            </div>
                            <div>
                                <label class="block mb-1 text-sm font-medium text-gray-700">
                                    Nama Template <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama_template" id="namaTemplate"
                                    value="{{ old('nama_template', $template->nama_template) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Contoh: Surat Keterangan Kematian">
                                @error('nama_template')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Konfigurasi -->
                        <div class="grid grid-cols-1 gap-4 mb-4 md:grid-cols-2">
                            <div>
                                <label class="block mb-1 text-sm font-medium text-gray-700">Posisi Tanda Tangan</label>
                                <select name="ttd_position" id="ttdPosition"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="left"
                                        {{ old('ttd_position', $template->ttd_position) == 'left' ? 'selected' : '' }}>
                                        Kiri</option>
                                    <option value="center"
                                        {{ old('ttd_position', $template->ttd_position) == 'center' ? 'selected' : '' }}>
                                        Tengah</option>
                                    <option value="right"
                                        {{ old('ttd_position', $template->ttd_position) == 'right' ? 'selected' : '' }}>
                                        Kanan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block mb-1 text-sm font-medium text-gray-700">Status Template</label>
                                <select name="is_active"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="1"
                                        {{ old('is_active', $template->is_active) == '1' ? 'selected' : '' }}>Aktif
                                    </option>
                                    <option value="0"
                                        {{ old('is_active', $template->is_active) == '0' ? 'selected' : '' }}>Nonaktif
                                    </option>
                                </select>
                            </div>
                        </div>

                        <!-- Panduan Penggunaan -->
                        <div class="editor-toolbar-info">
    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-600">
        <span class="font-medium">📝 Data Dinamis (Copy & paste ke editor):</span>

        {{-- ⭐ LOOPING SURAT ATTRIBUTES DARI DATABASE --}}
        @foreach($suratAttributes as $attr)
            @php
                $placeholder = '{{ $' . $attr->key . ' }}';
            @endphp
            <code class="px-2 py-1 text-blue-700 bg-blue-100 rounded cursor-pointer"
                  onclick="copyToClipboard('{{ $attr->key }}')"
                  title="Klik untuk copy">
                {{ $placeholder }}
            </code>
        @endforeach

        {{-- ⭐ TTD TETAP --}}
        @php
            $ttdPlaceholder = '{!! $ttd !!}';
        @endphp
        <code class="px-2 py-1 text-green-700 bg-green-100 rounded cursor-pointer"
              onclick="copyToClipboard('ttd')"
              title="Klik untuk copy">
            {{ $ttdPlaceholder }}
        </code>

        <span class="ml-2 text-xs text-gray-400">(Klik untuk copy)</span>
    </div>
</div>

                        <!-- TinyMCE Editor - Full Width -->
                        <div class="mb-4">
                            <label class="block mb-2 text-sm font-medium text-gray-700">
                                📄 Isi Template Surat <span class="text-red-500">*</span>
                            </label>
                            <div class="overflow-hidden border border-gray-300 rounded-lg">
                                <textarea id="htmlEditor" name="content" rows="20" class="hidden">{{ old('content', $template->content) }}</textarea>
                            </div>
                            <div class="flex flex-wrap gap-4 mt-3 text-xs text-gray-500">
                                <span>💡 <strong>Tips:</strong> Edit surat seperti di Word</span>
                                <span>🖼️ Bisa <strong>copy-paste</strong> dari Word</span>
                                <span>📎 Bisa <strong>insert gambar</strong> (logo, kop surat)</span>
                                <span>⌨️ <kbd>Ctrl+B</kbd> Bold | <kbd>Ctrl+I</kbd> Italic</span>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex justify-end gap-2 pt-4 border-t border-gray-200">
                            <a href="{{ route('dashboard.surat.template') }}"
                                class="flex items-center gap-1 px-4 py-2 text-gray-700 transition border border-gray-300 rounded-lg hover:bg-gray-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Batal
                            </a>
                            <button type="submit" id="submitBtn"
                                class="flex items-center gap-2 px-6 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                Update Template
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- TinyMCE CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.7/tinymce.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            tinymce.init({
                selector: '#htmlEditor',
                height: 550,
                menubar: true,
                plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'help', 'wordcount'
                ],
                toolbar: 'undo redo | formatselect | bold italic underline strikethrough | ' +
                    'alignleft aligncenter alignright alignjustify | ' +
                    'bullist numlist outdent indent | ' +
                    'link image media | table | ' +
                    'removeformat | code | fullscreen',
                content_style: 'body { font-family: "Times New Roman", Arial, serif; font-size: 12pt; line-height: 1.6; padding: 40px; max-width: 900px; margin: 0 auto; }',
                branding: false,
                resize: true,
                setup: function(editor) {
                    // Auto save dengan Ctrl+S
                    editor.addShortcut('Ctrl+S', 'Simpan Template', function() {
                        document.getElementById('templateForm').submit();
                    });
                }
            });
        });
    </script>
</x-app-layout>
