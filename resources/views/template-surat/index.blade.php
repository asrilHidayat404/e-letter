{{-- resources/views/pengajuan/cetak/template.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat - {{ $pengajuan->jenis_surat }}</title>
    <style>
        {!! $css !!}

        /* CSS default */
        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .no-print {
            display: block;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }

        @page {
            margin: 20mm;
            size: A4;
        }
    </style>
</head>

<body>
    <div class="container">
        {!! $content !!} {{-- ← TEMPLATE DARI DATABASE --}}
    </div>

    <!-- Tombol Cetak -->
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 999; display: flex; gap: 10px;">
        <button onclick="window.print()"
            style="padding: 12px 24px; background: #1a73e8; color: white; border: none; border-radius: 8px; cursor: pointer;">
            🖨️ Cetak
        </button>
        <button onclick="window.close()"
            style="padding: 12px 24px; background: #6c757d; color: white; border: none; border-radius: 8px; cursor: pointer;">
            ✕ Tutup
        </button>
    </div>

    <script>
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>

</html>
