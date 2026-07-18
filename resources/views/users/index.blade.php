<x-app-layout header="Data Waktu Pelayanan Surat Pengajuan">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Data Waktu Pelayanan Surat Pengajuan</h1>
        <p class="text-gray-600">Kelola jadwal waktu pelayanan administrasi surat</p>
    </div>

    <!-- Table Controls -->
    <div class="p-4 mb-6 bg-white border rounded-lg shadow-sm">
        <div class="flex flex-col items-start justify-between space-y-3 sm:flex-row sm:items-center sm:space-y-0">
            <div class="flex items-center justify-between w-full space-x-4">
                <!-- Search -->
                <div class="relative flex-1">
                    <input type="text" id="searchInput" placeholder="Search by name, email, or phone..."
                        class="w-full py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Create User Button -->
                <a href="{{ route('dashboard.manajemen.user.create') }}"
                   class="flex items-center px-4 py-2 text-white transition-colors bg-blue-600 rounded-lg hover:bg-blue-700 whitespace-nowrap">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create User
                </a>
            </div>
        </div>

        <!-- Data Table -->
        <div class="mt-4 overflow-hidden bg-white border rounded-lg shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">No.</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Name</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Telepon</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">ACTION</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody" class="bg-white divide-y divide-gray-200">
                        @php
                            $waktuPelayanan = [
                                ['hari' => 'Senin', 'waktu' => '07:00-18:00'],
                                ['hari' => 'Selasa', 'waktu' => '06:00-16:00'],
                                ['hari' => 'Rabu', 'waktu' => '08:00-18:00'],
                                ['hari' => 'Kamis', 'waktu' => '07:00-18:00'],
                                ['hari' => 'Jumat', 'waktu' => '13:00-17:00'],
                                ['hari' => 'Sabtu', 'waktu' => '07:00-14:00'],
                            ];
                        @endphp

                        @foreach ($users as $index => $item)
                            <tr class="hover:bg-gray-50 user-row" data-name="{{ strtolower($item['name']) }}"
                                data-email="{{ strtolower($item['email']) }}"
                                data-phone="{{ strtolower($item['nomor_telepon'] ?? '') }}">
                                <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 whitespace-nowrap">
                                    {{ $item['name'] }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $item['email'] }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $item['nomor_telepon'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                    <div class="flex space-x-2">
                                        <!-- Tombol Lihat KTP -->
                                        <button onclick="showKtpModal('{{ $item['file_ktp'] }}', '{{ $item['name'] }}')"
                                            class="text-green-600 transition-colors hover:text-green-900" title="Lihat KTP">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                </path>
                                            </svg>
                                        </button>

                                        <!-- Tombol Edit -->
                                        <button
                                            onclick="openEditModal({{ $item->id_user }}, '{{ addslashes($item->name) }}', '{{ addslashes($item->email) }}', '{{ addslashes($item->nomor_telepon) }}')"
                                            class="text-blue-600 transition-colors hover:text-blue-900" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('dashboard.manajemen.user.destroy', $item->id_user) }}"
                                            method="POST" class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus user {{ addslashes($item->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 transition-colors hover:text-red-900"
                                                title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="px-6 py-4 bg-white border-t border-gray-200">
                <div class="flex flex-col items-center justify-between space-y-3 sm:flex-row sm:space-y-0">
                    <div class="text-sm text-gray-700" id="tableInfo">
                        Menampilkan <span id="visibleCount">0</span> dari <span id="totalCount">0</span> entri
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="prevPage()" id="prevBtn"
                            class="px-3 py-1 text-sm text-gray-600 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">Previous</button>
                        <span id="pageInfo" class="px-3 py-1 text-sm text-gray-600">Halaman 1</span>
                        <button onclick="nextPage()" id="nextBtn"
                            class="px-3 py-1 text-sm text-gray-600 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">Next</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal untuk menampilkan KTP -->
        <div id="ktpModal"
            class="fixed inset-0 z-50 flex items-center justify-center hidden p-4 bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
                <!-- Modal Header -->
                <div class="flex items-center justify-between p-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800" id="ktpModalTitle">Lihat KTP</h3>
                    <button onclick="closeKtpModal()"
                        class="text-gray-400 transition-colors hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Modal Content -->
                <div class="p-4 overflow-auto">
                    <div id="ktpModalContent" class="text-center">
                        <!-- Konten akan diisi oleh JavaScript -->
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end p-4 border-t bg-gray-50">
                    <button onclick="closeKtpModal()"
                        class="px-4 py-2 text-white transition-colors bg-gray-600 rounded-lg hover:bg-gray-700">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Edit User -->
        <div id="editModal"
            class="fixed inset-0 z-50 flex items-center justify-center hidden p-4 bg-black bg-opacity-50">
            <div class="w-full max-w-md bg-white rounded-lg shadow-xl">
                <div class="flex items-center justify-between p-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Edit User</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 transition-colors hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form id="editUserForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-4 space-y-4">
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="name" id="edit_name" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="edit_email" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-700">Nomor Telepon</label>
                            <input type="text" name="nomor_telepon" id="edit_telepon"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="flex justify-end p-4 space-x-2 border-t bg-gray-50">
                        <button type="button" onclick="closeEditModal()"
                            class="px-4 py-2 text-gray-700 transition-colors bg-gray-200 rounded-lg hover:bg-gray-300">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-white transition-colors bg-blue-600 rounded-lg hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Data table pagination and search
        const rowsPerPage = 10;
        let currentPage = 1;
        let filteredRows = [];

        function initTable() {
            const rows = document.querySelectorAll('.user-row');
            filteredRows = Array.from(rows);
            updateTable();
        }

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('.user-row');

            filteredRows = Array.from(rows).filter(row => {
                const name = row.dataset.name || '';
                const email = row.dataset.email || '';
                const phone = row.dataset.phone || '';

                return name.includes(searchTerm) ||
                       email.includes(searchTerm) ||
                       phone.includes(searchTerm);
            });

            currentPage = 1;
            updateTable();
        }

        function updateTable() {
            const totalRows = filteredRows.length;
            const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;

            // Update total count
            document.getElementById('totalCount').textContent = totalRows;

            // Hide all rows first
            document.querySelectorAll('.user-row').forEach(row => row.style.display = 'none');

            // Show only filtered rows for current page
            const start = (currentPage - 1) * rowsPerPage;
            const end = Math.min(start + rowsPerPage, totalRows);

            for (let i = start; i < end; i++) {
                if (filteredRows[i]) {
                    filteredRows[i].style.display = '';
                }
            }

            // Update visible count
            document.getElementById('visibleCount').textContent = end - start;

            // Update pagination buttons
            document.getElementById('prevBtn').disabled = currentPage <= 1;
            document.getElementById('nextBtn').disabled = currentPage >= totalPages;
            document.getElementById('pageInfo').textContent = `Halaman ${currentPage} dari ${totalPages}`;
        }

        function prevPage() {
            if (currentPage > 1) {
                currentPage--;
                updateTable();
            }
        }

        function nextPage() {
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                updateTable();
            }
        }

        // Event listeners
        document.getElementById('searchInput').addEventListener('input', filterTable);

        // Initialize table on load
        document.addEventListener('DOMContentLoaded', initTable);

        // Fungsi untuk menampilkan modal KTP
        function showKtpModal(filePath, userName) {
            const modal = document.getElementById('ktpModal');
            const modalTitle = document.getElementById('ktpModalTitle');
            const modalContent = document.getElementById('ktpModalContent');

            modalTitle.textContent = `KTP - ${userName}`;

            const fileExtension = filePath.split('.').pop().toLowerCase();
            const fullFilePath = `/storage/${filePath}`;

            let content = '';

            if (['jpg', 'jpeg', 'png'].includes(fileExtension)) {
                content = `
                    <div class="space-y-4">
                        <img src="${fullFilePath}"
                             alt="KTP ${userName}"
                             class="max-w-full h-auto mx-auto rounded-lg shadow-md max-h-[500px] object-contain">
                        <p class="text-sm text-gray-600">File: ${filePath}</p>
                    </div>
                `;
            } else if (fileExtension === 'pdf') {
                content = `
                    <div class="space-y-4">
                        <div class="p-4 border-2 border-gray-300 rounded-lg bg-gray-50">
                            <svg class="w-16 h-16 mx-auto mb-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-lg font-medium text-gray-700">File PDF</p>
                            <p class="mb-4 text-sm text-gray-500">${filePath}</p>
                        </div>
                        <div class="flex justify-center space-x-4">
                            <a href="${fullFilePath}"
                               target="_blank"
                               class="flex items-center px-4 py-2 space-x-2 text-white transition-colors bg-blue-600 rounded-lg hover:bg-blue-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                <span>Download PDF</span>
                            </a>
                            <a href="${fullFilePath}"
                               target="_blank"
                               class="flex items-center px-4 py-2 space-x-2 text-white transition-colors bg-green-600 rounded-lg hover:bg-green-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <span>Buka di Tab Baru</span>
                            </a>
                        </div>
                    </div>
                `;
            } else {
                content = `
                    <div class="space-y-4">
                        <div class="p-6 text-center border-2 border-gray-300 rounded-lg bg-gray-50">
                            <svg class="w-16 h-16 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-lg font-medium text-gray-700">File Tidak Dapat Ditampilkan</p>
                            <p class="text-sm text-gray-500">Format file: ${fileExtension}</p>
                            <p class="text-sm text-gray-500">${filePath}</p>
                        </div>
                        <div class="flex justify-center">
                            <a href="${fullFilePath}"
                               target="_blank"
                               class="flex items-center px-4 py-2 space-x-2 text-white transition-colors bg-blue-600 rounded-lg hover:bg-blue-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                <span>Download File</span>
                            </a>
                        </div>
                    </div>
                `;
            }

            modalContent.innerHTML = content;
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // Fungsi untuk menutup modal
        function closeKtpModal() {
            const modal = document.getElementById('ktpModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Tutup modal ketika klik di luar konten modal
        document.getElementById('ktpModal').addEventListener('click', function(e) {
            if (e.target.id === 'ktpModal') {
                closeKtpModal();
            }
        });

        // Tutup modal dengan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeKtpModal();
            }
        });

        const updateUrlTemplate = "{{ route('dashboard.manajemen.user.update', ':id') }}";

        function openEditModal(id, name, email, telepon) {
            const form = document.getElementById('editUserForm');
            form.action = updateUrlTemplate.replace(':id', id);

            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_telepon').value = telepon;

            document.getElementById('editModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target.id === 'editModal') {
                closeEditModal();
            }
        });
    </script>

    <style>
        /* Animasi untuk modal */
        #ktpModal {
            transition: opacity 0.3s ease;
        }

        #ktpModal:not(.hidden) {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</x-app-layout>
