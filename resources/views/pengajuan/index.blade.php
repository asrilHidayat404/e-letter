<x-app-layout header="Daftar Pengajuan Permohonan">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    <style>
        /* Dropdown animation */
        [id^="actions-"] {
            transform-origin: top right;
            transition: all 0.15s ease-in-out;
            opacity: 0;
            transform: scale(0.95);
            pointer-events: none;
        }

        [id^="actions-"]:not(.hidden) {
            opacity: 1;
            transform: scale(1);
            pointer-events: all;
        }

        /* DataTable Custom */
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 6px 12px 6px 32px;
            margin-left: 8px;
            outline: none;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #3b82f6;
            ring: 2px solid #3b82f6;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 4px 8px;
            outline: none;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 4px 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            margin: 0 2px;
            background: white;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #3b82f6;
            color: white !important;
            border-color: #3b82f6;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #e5e7eb;
        }

        .dataTables_wrapper .dataTables_info {
            padding-top: 8px;
        }
    </style>

    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            {{-- Stats Cards Grid --}}
            <div class="grid grid-cols-2 gap-3 mb-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="p-4 transition-all duration-200 border border-blue-200 shadow-sm bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl hover:shadow-md">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="mb-1 text-xs font-medium tracking-wider text-blue-700 uppercase">Total</p>
                            <p class="text-2xl font-bold text-gray-800" id="totalStats">0</p>
                        </div>
                        <div class="p-2 bg-white rounded-lg shadow-sm">
                            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-600">Semua pengajuan</p>
                </div>

                <div class="p-4 transition-all duration-200 border border-yellow-200 shadow-sm bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl hover:shadow-md">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="mb-1 text-xs font-medium tracking-wider text-yellow-700 uppercase">Menunggu</p>
                            <p class="text-2xl font-bold text-gray-800" id="menungguStats">0</p>
                        </div>
                        <div class="p-2 bg-white rounded-lg shadow-sm">
                            <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-600">Perlu validasi</p>
                </div>

                <div class="p-4 transition-all duration-200 border border-green-200 shadow-sm bg-gradient-to-br from-green-50 to-green-100 rounded-xl hover:shadow-md">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="mb-1 text-xs font-medium tracking-wider text-green-700 uppercase">Disetujui</p>
                            <p class="text-2xl font-bold text-gray-800" id="disetujuiStats">0</p>
                        </div>
                        <div class="p-2 bg-white rounded-lg shadow-sm">
                            <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-600">Sudah diproses</p>
                </div>

                <div class="p-4 transition-all duration-200 border border-red-200 shadow-sm bg-gradient-to-br from-red-50 to-red-100 rounded-xl hover:shadow-md">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="mb-1 text-xs font-medium tracking-wider text-red-700 uppercase">Ditolak</p>
                            <p class="text-2xl font-bold text-gray-800" id="ditolakStats">0</p>
                        </div>
                        <div class="p-2 bg-white rounded-lg shadow-sm">
                            <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-600">Tidak disetujui</p>
                </div>
            </div>

            {{-- Main Table Container --}}
            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-xl">
                <div class="px-4 py-4 border-b border-gray-200 sm:px-6 bg-gray-50">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">Daftar Pengajuan</h2>
                            <p class="mt-1 text-sm text-gray-500">Kelola semua pengajuan permohonan</p>
                        </div>
                    </div>
                </div>

                <div class="p-4 overflow-x-auto">
                    <table class="w-full min-w-full divide-y divide-gray-200" id="pengajuanTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase sm:px-6">No</th>
                                <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase sm:px-6">Nama</th>
                                <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase sm:px-6">Jenis Surat</th>
                                <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase sm:px-6">Telepon</th>
                                <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase sm:px-6">Status</th>
                                <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase sm:px-6">Tanggal</th>
                                <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase sm:px-6">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail --}}
    <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-[9999] p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-gray-50">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Detail Permohonan</h3>
                    <p class="mt-1 text-sm text-gray-600" id="detailId">ID: -</p>
                </div>
                <button onclick="closeDetail()" class="p-2 text-gray-400 transition rounded-full hover:text-gray-600 hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]" id="detailContent"></div>
            <div class="flex justify-end px-6 py-4 space-x-3 border-t border-gray-200 bg-gray-50">
                <button onclick="closeDetail()" class="px-4 py-2 text-gray-700 transition border border-gray-300 rounded-lg hover:bg-gray-50">Tutup</button>
            </div>
        </div>
    </div>

    {{-- Modal Edit Status --}}
{{-- Modal Edit Status --}}
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-[9999] p-4">
    <div class="w-full max-w-2xl bg-white shadow-2xl rounded-xl max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 z-10 px-6 py-4 bg-white border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Ubah Status Permohonan</h3>
            <p class="mt-1 text-sm text-gray-500" id="editId">ID: -</p>
        </div>
        <div class="p-6">
            <form id="statusForm">
                @csrf
                <div class="mb-6">
                    <label class="block mb-3 text-sm font-medium text-gray-700">Pilih Status</label>
                    <div class="space-y-3">
                        @foreach (['diajukan', 'divalidasi', 'disetujui', 'ditolak'] as $status)
                            @php
                                $statusColors = [
                                    'diajukan' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'divalidasi' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'disetujui' => 'bg-green-100 text-green-800 border-green-200',
                                    'ditolak' => 'bg-red-100 text-red-800 border-red-200',
                                ];
                            @endphp
                            <label class="flex items-center p-3 rounded-lg border hover:bg-gray-50 cursor-pointer {{ $statusColors[$status] }}">
                                <input type="radio" name="status" value="{{ $status }}" class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500 status-radio">
                                <span class="ml-3 text-sm font-medium">{{ ucfirst($status) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Area Tanda Tangan Elektronik (hanya tampilan, tidak simpan ke DB) --}}
                <div id="ttdArea" class="hidden p-4 mb-6 border-2 border-blue-200 rounded-lg bg-blue-50">
                    <div class="flex items-center mb-3">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                        <h4 class="font-semibold text-blue-800">Tanda Tangan Elektronik</h4>
                        <span class="ml-2 text-xs text-blue-600 bg-blue-100 px-2 py-0.5 rounded-full">SIMULASI</span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-700">Nama Penandatangan</label>
                            <input type="text" id="ttdName" value="{{ Auth::user()->name }}"
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-700">Jabatan</label>
                            <select id="ttdPosition" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="Kepala Desa">Kepala Desa</option>
                                <option value="Sekretaris Desa">Sekretaris Desa</option>
                                <option value="Kaur Umum">Kaur Umum</option>
                                <option value="Kaur Keuangan">Kaur Keuangan</option>
                                <option value="Kasi Pemerintahan">Kasi Pemerintahan</option>
                                <option value="Kasi Kesejahteraan">Kasi Kesejahteraan</option>
                                <option value="Kasi Pelayanan">Kasi Pelayanan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="block mb-1 text-sm font-medium text-gray-700">Gambar Tanda Tangan</label>
                        <div class="p-2 bg-white border-2 border-gray-300 border-dashed rounded-lg">
                            <canvas id="signatureCanvas" width="400" height="120"
                                class="w-full h-auto bg-white rounded-lg cursor-crosshair"></canvas>
                        </div>
                        <div class="flex justify-between mt-2">
                            <div class="flex space-x-2">
                                <button type="button" onclick="clearSignature()"
                                    class="px-3 py-1 text-xs text-red-600 transition border border-red-300 rounded-lg hover:bg-red-50">
                                    <svg class="inline w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Hapus
                                </button>
                                <button type="button" onclick="undoSignature()"
                                    class="px-3 py-1 text-xs text-gray-600 transition border border-gray-300 rounded-lg hover:bg-gray-50">
                                    <svg class="inline w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a5 5 0 015 5v2M3 10l4-4M3 10l4 4"/>
                                    </svg>
                                    Undo
                                </button>
                            </div>
                            <span class="text-xs text-gray-500">Gambar dengan mouse untuk menandatangani</span>
                        </div>
                        {{-- Hidden input untuk menyimpan data tanda tangan sementara --}}
                        <input type="hidden" id="ttdData" name="ttd_data">
                        <input type="hidden" id="ttdNameHidden" name="ttd_name">
                        <input type="hidden" id="ttdPositionHidden" name="ttd_position">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block mb-2 text-sm font-medium text-gray-700">Catatan (Opsional)</label>
                    <textarea name="catatan" id="editCatatan" rows="3"
                        class="w-full px-3 py-2 text-sm transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                </div>
            </form>
        </div>

        <div class="sticky bottom-0 flex justify-end px-6 py-4 space-x-3 border-t border-gray-200 bg-gray-50">
            <button onclick="closeEditModal()" class="px-4 py-2 text-gray-700 transition border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
            <button onclick="submitStatus()" class="px-4 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>
    </div>
</div>

    {{-- jQuery & DataTables --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script>
        let selectedId = null;
        let table = null;

      $(document).ready(function() {
    table = $('#pengajuanTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("dashboard.pengajuan.data") }}',
            type: 'GET',
            dataSrc: function(json) {
                updateStats(json);
                return json.data;
            }
        },
        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'nama',  // <-- HARUS ADA data dan name
                name: 'nama',
                render: function(data, type, row) {
                    return `
                        <div class="flex items-center">
                            <div class="flex items-center justify-center flex-shrink-0 mr-3 text-sm font-semibold text-blue-600 border border-blue-200 rounded-full h-9 w-9 bg-gradient-to-br from-blue-100 to-blue-50">
                                ${row.initial}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">${data}</div>
                                <div class="text-xs text-gray-500">ID: ${row.short_id}</div>
                            </div>
                        </div>
                    `;
                }
            },
            {
                data: 'jenis_surat',
                name: 'jenis_surat',
                render: function(data) {
                    return `
                        <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-blue-700 rounded-full bg-blue-50">
                            <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                            </svg>
                            ${data}
                        </span>
                    `;
                }
            },
            {
                data: 'telepon',
                name: 'telepon',
                render: function(data) {
                    return `
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            ${data}
                        </div>
                    `;
                }
            },
            {
                data: 'status_badge',
                name: 'status_badge',
                orderable: false,
                searchable: false
            },
            {
                data: 'created_date',  // <-- HARUS ADA data dan name
                name: 'created_date',
                render: function(data, type, row) {
                    return `
                        <div class="font-medium">${data}</div>
                        <div class="text-xs text-gray-500">${row.created_time}</div>
                    `;
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ],
        pageLength: 10,
        responsive: true,
        language: {
            search: "Cari:",
            searchPlaceholder: "Cari nama, telepon, atau jenis surat...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            zeroRecords: "Tidak ada data yang ditemukan",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });
});

        function updateStats(json) {
            const total = json.recordsTotal || 0;
            let menunggu = 0, disetujui = 0, ditolak = 0;

            if (json.data) {
                json.data.forEach(item => {
                    if (item.status === 'diajukan' || item.status === 'divalidasi') menunggu++;
                    else if (item.status === 'disetujui') disetujui++;
                    else if (item.status === 'ditolak') ditolak++;
                });
            }

            document.getElementById('totalStats').textContent = total;
            document.getElementById('menungguStats').textContent = menunggu;
            document.getElementById('disetujuiStats').textContent = disetujui;
            document.getElementById('ditolakStats').textContent = ditolak;
        }

        // Toggle actions dropdown
        function toggleActions(event, id) {
            event.stopPropagation();
            event.preventDefault();

            const button = event.currentTarget;
            const dropdown = document.getElementById(`actions-${id}`);

            if (!dropdown) return;

            document.querySelectorAll('[id^="actions-"]').forEach(el => {
                if (el.id !== `actions-${id}`) {
                    el.classList.add('hidden');
                }
            });

            const isHidden = dropdown.classList.contains('hidden');

            if (isHidden) {
                document.querySelectorAll('[id^="actions-"]').forEach(el => {
                    el.classList.add('hidden');
                });

                dropdown.classList.remove('hidden');

                const rect = button.getBoundingClientRect();
                const viewportWidth = window.innerWidth;
                const dropdownWidth = 224;

                let left = rect.right + window.scrollX - dropdownWidth;
                let top = rect.bottom + window.scrollY + 4;

                if (left < 10) left = rect.left + window.scrollX;
                if (left + dropdownWidth > viewportWidth - 10) left = viewportWidth - dropdownWidth - 10;

                const spaceBelow = window.innerHeight - rect.bottom;
                const dropdownHeight = dropdown.scrollHeight;

                if (spaceBelow < dropdownHeight && rect.top > dropdownHeight) {
                    top = rect.top + window.scrollY - dropdownHeight - 4;
                }

                dropdown.style.position = 'fixed';
                dropdown.style.left = `${Math.max(10, left)}px`;
                dropdown.style.top = `${Math.max(10, top)}px`;
                dropdown.style.zIndex = '99999';

                setTimeout(() => {
                    document.addEventListener('click', closeDropdownOutside);
                }, 100);
            } else {
                dropdown.classList.add('hidden');
                document.removeEventListener('click', closeDropdownOutside);
            }
        }

        function closeDropdownOutside(event) {
            const target = event.target;
            const dropdown = target.closest('[id^="actions-"]');
            const button = target.closest('[onclick^="toggleActions"]');

            if (!dropdown && !button) {
                document.querySelectorAll('[id^="actions-"]').forEach(el => {
                    el.classList.add('hidden');
                });
                document.removeEventListener('click', closeDropdownOutside);
            }
        }

        // Open Detail Modal
        function openDetail(id) {
            selectedId = id;
            document.getElementById('detailId').textContent = `ID: ${id}`;

            fetch(`/dashboard/pengajuan/${id}/detail`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const item = data.data;
                    document.getElementById('detailContent').innerHTML = `
                        <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-2">
                            <div class="space-y-4">
                                <div>
                                    <label class="block mb-1 text-sm font-medium text-gray-600">Nama Lengkap</label>
                                    <div class="px-4 py-3 border border-gray-200 rounded-lg bg-gray-50">
                                        <p class="text-gray-900">${item.nama}</p>
                                    </div>
                                </div>
                                <div>
                                    <label class="block mb-1 text-sm font-medium text-gray-600">Nomor Telepon</label>
                                    <div class="px-4 py-3 border border-gray-200 rounded-lg bg-gray-50">
                                        <p class="text-gray-900">${item.telepon}</p>
                                    </div>
                                </div>
                                <div>
                                    <label class="block mb-1 text-sm font-medium text-gray-600">Jenis Surat</label>
                                    <div class="px-4 py-3 border border-gray-200 rounded-lg bg-gray-50">
                                        <p class="text-gray-900">${item.jenis_surat}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label class="block mb-1 text-sm font-medium text-gray-600">Status</label>
                                    <div class="px-4 py-3 border border-gray-200 rounded-lg bg-gray-50">
                                        <p class="text-gray-900">${ucfirst(item.status)}</p>
                                    </div>
                                </div>
                                <div>
                                    <label class="block mb-1 text-sm font-medium text-gray-600">Tanggal Pengajuan</label>
                                    <div class="px-4 py-3 border border-gray-200 rounded-lg bg-gray-50">
                                        <p class="text-gray-900">${new Date(item.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' })}</p>
                                    </div>
                                </div>
                                <div>
                                    <label class="block mb-1 text-sm font-medium text-gray-600">File KTP</label>
                                    ${item.ktp ?
                                        `<a href="/storage/${item.ktp}" target="_blank" class="inline-flex items-center px-4 py-2 text-blue-700 transition border border-blue-200 rounded-lg bg-blue-50 hover:bg-blue-100">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                            </svg>
                                            Lihat File KTP
                                        </a>` :
                                        '<span class="text-gray-500">Tidak ada file KTP</span>'
                                    }
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-600">Detail Permohonan</label>
                            <div class="p-4 border border-gray-200 rounded-lg bg-gray-50">
                                <p class="text-gray-900 whitespace-pre-line">${item.detail_permohonan}</p>
                            </div>
                        </div>
                    `;
                    document.getElementById('detailModal').classList.remove('hidden');
                    document.getElementById('detailModal').classList.add('flex');
                    document.body.style.overflow = 'hidden';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Gagal mengambil data detail', 'error');
            });
        }

        function closeDetail() {
            document.getElementById('detailModal').classList.add('hidden');
            document.getElementById('detailModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        // Open Edit Modal
        function openEditModal(id) {
            selectedId = id;
            document.getElementById('editId').textContent = `ID: ${id}`;
            document.getElementById('statusForm').reset();
            document.getElementById('editCatatan').value = '';

            fetch(`/dashboard/pengajuan/${id}/detail`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const item = data.data;
                    document.querySelectorAll('.status-radio').forEach(radio => {
                        radio.checked = radio.value === item.status;
                    });
                }
            })
            .catch(error => console.error('Error:', error));

            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        // Submit Status
  // Submit Status
function submitStatus() {
    if (!selectedId) return;

    const form = document.getElementById('statusForm');
    const formData = new FormData(form);

    // Ambil data tanda tangan dari canvas
    const ttdData = document.getElementById('ttdData').value;
    const ttdName = document.getElementById('ttdName').value;
    const ttdPosition = document.getElementById('ttdPosition').value;

    // Tambahkan ke form data (tidak disimpan ke DB, hanya dikirim ke server untuk session)
    if (ttdData) {
        formData.append('ttd_data', ttdData);
        formData.append('ttd_name', ttdName);
        formData.append('ttd_position', ttdPosition);
    }

    // Validasi: Jika status disetujui tapi tidak ada tanda tangan
    const selectedStatus = document.querySelector('input[name="status"]:checked');
    if (selectedStatus && selectedStatus.value === 'disetujui' && !ttdData) {
        showNotification('Harap berikan tanda tangan elektronik untuk menyetujui surat!', 'warning');
        return;
    }

    fetch(`/dashboard/update-status-surat/${selectedId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            closeEditModal();
            table.ajax.reload();
        } else {
            showNotification(data.message || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan saat mengupdate status', 'error');
    });
}

        // Delete Pengajuan
        function deletePengajuan(id, nama) {
            if (confirm(`Apakah Anda yakin ingin menghapus pengajuan dari ${nama}?`)) {
                fetch(`/dashboard/pengajuan/delete/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                        table.ajax.reload();
                    } else {
                        showNotification(data.message || 'Terjadi kesalahan', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Terjadi kesalahan saat menghapus', 'error');
                });
            }
        }

        // Print Surat
        function printSurat(id) {
            window.open(`/pengajuan/${id}/cetak`, '_blank');
        }

        // Notification
        function showNotification(message, type = 'info') {
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                info: 'bg-blue-500',
                warning: 'bg-yellow-500'
            };

            const oldNotification = document.querySelector('.custom-notification');
            if (oldNotification) oldNotification.remove();

            const notification = document.createElement('div');
            notification.className = `custom-notification fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-[99999] transition-all transform translate-y-0 opacity-100`;
            notification.innerHTML = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(-20px)';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        function ucfirst(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
        let isDrawing = false;
let lastX = 0;
let lastY = 0;
let signatureHistory = [];
let currentStep = -1;

// Inisialisasi canvas setelah modal terbuka
function initSignatureCanvas() {
    const canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    // Set canvas background to white
    ctx.fillStyle = 'white';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Drawing functions
    function startDrawing(e) {
        e.preventDefault();
        isDrawing = true;
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;

        const x = (e.clientX - rect.left) * scaleX;
        const y = (e.clientY - rect.top) * scaleY;

        lastX = x;
        lastY = y;

        // Save state for undo
        saveSignatureState();
    }

    function draw(e) {
        e.preventDefault();
        if (!isDrawing) return;

        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;

        const x = (e.clientX - rect.left) * scaleX;
        const y = (e.clientY - rect.top) * scaleY;

        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(x, y);
        ctx.strokeStyle = '#1a1a1a';
        ctx.lineWidth = 2.5;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.stroke();

        lastX = x;
        lastY = y;
    }

    function stopDrawing(e) {
        e.preventDefault();
        if (isDrawing) {
            isDrawing = false;
            saveSignatureState();
        }
    }

    function saveSignatureState() {
        const dataUrl = canvas.toDataURL('image/png');
        // Hapus state setelah currentStep
        signatureHistory = signatureHistory.slice(0, currentStep + 1);
        signatureHistory.push(dataUrl);
        currentStep++;

        // Update hidden input
        document.getElementById('ttdData').value = dataUrl;
    }

    // Canvas events
    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDrawing);
    canvas.addEventListener('mouseleave', stopDrawing);

    // Touch events for mobile
    canvas.addEventListener('touchstart', function(e) {
        e.preventDefault();
        const touch = e.touches[0];
        const mouseEvent = new MouseEvent('mousedown', {
            clientX: touch.clientX,
            clientY: touch.clientY,
        });
        canvas.dispatchEvent(mouseEvent);
    });

    canvas.addEventListener('touchmove', function(e) {
        e.preventDefault();
        const touch = e.touches[0];
        const mouseEvent = new MouseEvent('mousemove', {
            clientX: touch.clientX,
            clientY: touch.clientY,
        });
        canvas.dispatchEvent(mouseEvent);
    });

    canvas.addEventListener('touchend', function(e) {
        e.preventDefault();
        const mouseEvent = new MouseEvent('mouseup', {});
        canvas.dispatchEvent(mouseEvent);
    });
}

// Clear signature
function clearSignature() {
    const canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;

    if (confirm('Hapus tanda tangan?')) {
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = 'white';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        signatureHistory = [];
        currentStep = -1;
        document.getElementById('ttdData').value = '';
    }
}

// Undo signature
function undoSignature() {
    const canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;

    if (currentStep > 0) {
        currentStep--;
        const img = new Image();
        img.onload = function() {
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 0, 0);
            document.getElementById('ttdData').value = signatureHistory[currentStep];
        };
        img.src = signatureHistory[currentStep];
    }
}

// ===================== SHOW/HIDE TTD AREA =====================
// Jalankan setelah DOM loaded
document.addEventListener('DOMContentLoaded', function() {
    // Event listener untuk status radio
    document.querySelectorAll('.status-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const ttdArea = document.getElementById('ttdArea');
            if (this.value === 'disetujui') {
                ttdArea.classList.remove('hidden');
                // Inisialisasi canvas setelah ditampilkan
                setTimeout(initSignatureCanvas, 100);
            } else {
                ttdArea.classList.add('hidden');
            }
        });
    });
});

    </script>
</x-app-layout>
