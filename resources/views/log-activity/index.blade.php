<x-app-layout header="Log Aktivitas Perubahan Status Surat">
    <div class="py-6 max-w-7xl mx-auto">
        <h3 class="text-3xl mb-10">Log Activities</h3>
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2">No.</th>
                        <th class="px-4 py-2">Tanggal</th>
                        <th class="px-4 py-2">Oleh</th>
                        <th class="px-4 py-2">Status Lama</th>
                        <th class="px-4 py-2">Status Baru</th>
                        <th class="px-4 py-2">Pengaju Surat</th>
                        <th class="px-4 py-2">Jenis Surat</th>
                        <th class="px-4 py-2">Detail Permohonan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr class="border-t">

                            <td class="px-4 py-2">
                                {{ $loop->iteration }}.
                            <td class="px-4 py-2">
                                {{ $log->created_at->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') }}
                            </td>
                            <td class="px-4 py-2">
                                {{ optional($log->user)->name ?? 'System' }}
                            </td>
                            <td class="px-4 py-2 text-red-600">
                                {{ $log->old_values['status'] ?? '-' }}
                            </td>
                            <td class="px-4 py-2 text-green-600 font-semibold">
                                {{ $log->new_values['status'] ?? '-' }}
                            </td>
                            <td class="px-4 py-2 text-green-600 font-semibold">
                                {{ $log->pengaju->name ?? '-' }}
                            </td>
                            <td class="px-4 py-2 text-green-600 font-semibold">
                                {{ $log->jenis_surat ?? '-' }}
                            </td>
                            <td class="px-4 py-2 text-green-600 font-semibold">
                                {{ $log->detail_permohonan ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
