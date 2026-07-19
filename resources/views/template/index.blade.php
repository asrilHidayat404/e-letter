{{-- resources/views/template/index.blade.php --}}
<x-app-layout header="Manajemen Template Surat">
    <style>
        .template-card {
            transition: all 0.2s ease;
        }

        .template-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .preview-modal-content {
            max-height: 80vh;
            overflow-y: auto;
        }

        .preview-modal-content iframe {
            width: 100%;
            min-height: 600px;
            border: none;
            background: white;
        }

        .badge-preview {
            background: #f3e8ff;
            color: #6b21a8;
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-r-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Template Surat</h1>
                    <p class="text-sm text-gray-500 mt-1">Kelola template surat untuk semua jenis surat</p>
                </div>
                <a href="{{ route('dashboard.template.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Template
                </a>
            </div>

            <!-- Grid Template -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($templates as $template)
                    <div class="template-card bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="p-5">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="font-semibold text-gray-800 text-sm leading-tight">
                                        {{ $template->jenis_surat }}
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-1">{{ $template->nama_template }}</p>
                                </div>
                                <span
                                    class="px-2 py-1 rounded-full text-xs font-medium {{ $template->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $template->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>

                            <div class="flex items-center gap-3 text-xs text-gray-500 mb-4">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    {{ ucfirst($template->ttd_position) }}
                                </span>
                                <span class="text-gray-300">|</span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                    {{ strlen($template->content) }} karakter
                                </span>
                            </div>

                            <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
                                <a href="{{ route('dashboard.template.edit', $template->id) }}"
                                    class="flex-1 text-center px-3 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition text-sm font-medium">
                                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                    Edit
                                </a>
                                <button onclick="previewTemplate({{ $template->id }})"
                                    class="px-3 py-2 bg-purple-50 text-purple-600 rounded-lg hover:bg-purple-100 transition text-sm font-medium">
                                    <svg class="inline w-4 h-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                                <button onclick="deleteTemplate({{ $template->id }}, '{{ $template->jenis_surat }}')"
                                    class="px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                                    <svg class="inline w-4 h-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-xl border border-gray-200 shadow-sm p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada template</h3>
                        <p class="mt-1 text-sm text-gray-500">Silahkan tambahkan template surat terlebih dahulu.</p>
                        <a href="{{ route('dashboard.template.create') }}"
                            class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Tambah Template
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>

    <!-- Modal Preview -->
    <div id="previewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-[9999] p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800" id="previewTitle">Preview Template</h3>
                    <p class="text-sm text-gray-500" id="previewSubtitle">Jenis Surat</p>
                </div>
                <button onclick="closePreview()"
                    class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 p-2 rounded-full transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-4 bg-gray-50 preview-modal-content">
                <iframe id="previewFrame"
                    class="w-full min-h-[600px] bg-white rounded-lg border border-gray-200"></iframe>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end gap-2">
                <button onclick="closePreview()"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Tutup
                </button>
                <button onclick="window.print()"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak
                </button>
            </div>
        </div>
    </div>

    <script>
        function deleteTemplate(id, nama) {
            if (confirm('Apakah Anda yakin ingin menghapus template "' + nama + '"?')) {
                fetch(`/dashboard/template/${id}/destroy`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert(data.message || 'Gagal menghapus template');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menghapus template');
                    });
            }
        }

        function previewTemplate(id) {
            const modal = document.getElementById('previewModal');
            const frame = document.getElementById('previewFrame');
            const title = document.getElementById('previewTitle');
            const subtitle = document.getElementById('previewSubtitle');

            // Cari template dari data yang sudah ada di tabel
            const rows = document.querySelectorAll('tbody tr');
            let templateData = null;

            rows.forEach(row => {
                const editLink = row.querySelector('a[href*="/edit"]');
                if (editLink) {
                    const templateId = editLink.href.split('/').pop();
                    if (templateId == id) {
                        const nameCell = row.querySelector('td:nth-child(2)');
                        const statusCell = row.querySelector('td:nth-child(4)');
                        templateData = {
                            id: id,
                            name: nameCell ? nameCell.textContent.trim() : 'Template',
                            status: statusCell ? statusCell.textContent.trim() : 'Aktif'
                        };
                    }
                }
            });

            if (!templateData) {
                // Fallback jika tidak ditemukan di tabel
                templateData = {
                    id: id,
                    name: 'Template #' + id,
                    status: ''
                };
            }

            title.textContent = 'Preview: ' + templateData.name;
            subtitle.textContent = 'Template Surat';

            // Ambil data template via AJAX
            fetch(`/dashboard/template/${id}/preview`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const doc = frame.contentDocument || frame.contentWindow.document;
                        doc.open();
                        doc.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <meta charset="UTF-8">
                            <style>
                                body {
                                    font-family: "Times New Roman", Arial, serif;
                                    padding: 40px;
                                    color: #1a1a1a;
                                    background: white;
                                    font-size: 12pt;
                                    line-height: 1.6;
                                    margin: 0;
                                }
                                .container {
                                    max-width: 900px;
                                    margin: 0 auto;
                                }
                                ${data.css || ''}
                            </style>
                        </head>
                        <body>
                            <div class="container">${data.rendered_content}</div>
                        </body>
                        </html>
                    `);
                        doc.close();

                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                        document.body.style.overflow = 'hidden';
                    } else {
                        alert(data.message || 'Gagal memuat preview');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memuat preview');
                });
        }

        function closePreview() {
            const modal = document.getElementById('previewModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';

            // Clear iframe
            const frame = document.getElementById('previewFrame');
            const doc = frame.contentDocument || frame.contentWindow.document;
            doc.write('');
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePreview();
            }
        });

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.id === 'previewModal') {
                closePreview();
            }
        });
    </script>
</x-app-layout>
