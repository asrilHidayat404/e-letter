{{-- resources/views/surat/generate.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Surat - {{ $pengajuan->jenis_surat }}</title>
    <style>
        {!! $css !!}

        /* Tambahan style */
        body {
            font-family: 'Times New Roman', Arial, serif;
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
            position: relative;
        }

        .no-print {
            display: block;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                padding: 20px;
                margin: 0;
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
        {!! $content !!}
    </div>
    @if (isset($ttd) && !empty($ttd['data']))
        <div style="margin-top: 40px; text-align: right; border-top: 1px solid #ddd; padding-top: 20px;">
            <div style="display: inline-block; text-align: right; min-width: 220px;">
                <p style="font-size: 12px; color: #666; margin-bottom: 5px;">Mengetahui,</p>
                <div style="margin: 10px 0; min-height: 70px;">
                    <img src="{{ $ttd['data'] }}" alt="Tanda Tangan" style="max-height: 70px;">
                </div>
                <div style="font-weight: bold; font-size: 14px;">{{ $ttd['name'] ?? 'Admin' }}</div>
                <div style="font-size: 12px; color: #555;">{{ $ttd['position'] ?? 'Kepala Desa' }}</div>
                <div style="font-size: 10px; color: #888; margin-top: 3px;">{{ now()->translatedFormat('d F Y') }}</div>
            </div>
        </div>
    @else
        <!-- Tombol Aksi -->
        <div class="no-print"
            style="position: fixed; bottom: 20px; right: 20px; z-index: 999; display: flex; flex-direction: column; gap: 10px;">
            <div style="display: flex; gap: 10px;">
                <button onclick="window.print()"
                    style="padding: 12px 24px; background: #1a73e8; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    🖨️ Cetak
                </button>
                <button onclick="window.close()"
                    style="padding: 12px 24px; background: #6c757d; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    ✕ Tutup
                </button>
            </div>
            <a href="{{ route('dashboard.surat.pdf', $pengajuan->id) }}"
                style="display: block; padding: 12px 24px; background: #28a745; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; text-align: center; text-decoration: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                📄 Download PDF
            </a>
        </div>

        <script>
            @if (request()->has('print'))
                window.onload = function() {
                    setTimeout(function() {
                        window.print();
                    }, 1500);
                }
            @endif

            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                    e.preventDefault();
                    window.print();
                }
            });
        </script>
</body>

</html>
