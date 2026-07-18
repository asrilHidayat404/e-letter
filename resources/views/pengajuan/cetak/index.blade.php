<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Surat Permohonan - {{ $pengajuan->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Arial, serif;
            padding: 40px;
            color: #1a1a1a;
            background: white;
            font-size: 14px;
            line-height: 1.6;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
        }

        /* Watermark */
        .watermark {
            position: fixed;
            bottom: 80px;
            right: 80px;
            opacity: 0.06;
            font-size: 72px;
            font-weight: bold;
            color: #1a1a1a;
            transform: rotate(-30deg);
            pointer-events: none;
            z-index: 0;
            letter-spacing: 10px;
        }

        /* Header Surat */
        .header {
            text-align: center;
            border-bottom: 3px double #1a1a1a;
            padding-bottom: 20px;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .header .logo {
            font-size: 28px;
            font-weight: bold;
            color: #1a1a1a;
            letter-spacing: 2px;
        }

        .header .logo-sub {
            font-size: 14px;
            color: #555;
            margin-top: 2px;
        }

        .header h1 {
            font-size: 22px;
            margin-top: 10px;
            color: #1a1a1a;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header .nomor {
            margin-top: 8px;
            font-size: 14px;
            color: #555;
        }

        .header .tanggal {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
        }

        /* Body Surat */
        .content {
            margin: 30px 0;
            position: relative;
            z-index: 1;
        }

        .content .row {
            display: flex;
            padding: 6px 0;
            border-bottom: 1px dashed #eee;
        }

        .content .row:last-child {
            border-bottom: none;
        }

        .content .label {
            width: 160px;
            font-weight: 600;
            color: #444;
            flex-shrink: 0;
        }

        .content .value {
            flex: 1;
            color: #1a1a1a;
        }

        .detail-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 18px;
            border-radius: 6px;
            margin: 20px 0;
            line-height: 1.8;
        }

        .detail-box h4 {
            color: #444;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .detail-box p {
            text-align: justify;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #28a745;
            color: white;
        }

        /* Tanda Tangan */
        .footer {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid #dee2e6;
            position: relative;
            z-index: 1;
        }

        .signature-area {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            gap: 40px;
        }

      /* Tanda Tangan - Perbaikan */
.signature-box {
    text-align: center;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.signature-box .label {
    font-size: 12px;
    color: #666;
    font-weight: 600;
    margin-bottom: 5px;
}

.signature-box .name-title {
    font-weight: bold;
    margin-top: 10px;
    font-size: 15px;
}

.signature-box .position-text {
    font-size: 13px;
    color: #555;
    margin-top: 2px;
}

.signature-box .line {
    border-bottom: 1.5px solid #333;
    width: 200px;
    margin: 0 auto;
}

.signature-box .ttd-image {
    max-height: 70px;
    margin: 10px auto;
    display: block;
}

.signature-box .ttd-date {
    font-size: 11px;
    color: #888;
    margin-top: 5px;
}

/* Area kosong untuk pemohon */
.signature-box .signature-spacer {
    min-height: 70px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    padding-bottom: 5px;
    flex: 1;
}
        /* Info TTD */
        .ttd-info {
            margin-top: 20px;
            padding: 12px 16px;
            border-radius: 6px;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ttd-info .icon {
            font-size: 20px;
        }

        .ttd-info .text {
            font-size: 13px;
            color: #155724;
        }

        .ttd-info .text strong {
            font-weight: 600;
        }

        /* Footer Bawah */
        .bottom-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
        }

        .bottom-footer p {
            font-size: 11px;
            color: #999;
        }

        /* QR Code */
        .qr-section {
            text-align: center;
            margin-top: 20px;
        }

        .qr-section .qr-placeholder {
            display: inline-block;
            padding: 8px 16px;
            border: 1px dashed #ccc;
            border-radius: 4px;
            font-size: 10px;
            color: #999;
        }

        /* Print Styles */
        @media print {
            body {
                padding: 20px;
                margin: 0;
            }

            .watermark {
                opacity: 0.05;
            }

            .no-print {
                display: none !important;
            }

            .container {
                max-width: 100%;
            }

            .signature-box .line {
                border-bottom: 1.5px solid #333;
            }

            .detail-box {
                background: #f8f9fa;
                border: 1px solid #dee2e6;
            }

            .ttd-info {
                background: #d4edda;
                border: 1px solid #c3e6cb;
            }
        }

        @page {
            margin: 20mm;
            size: A4;
        }

        /* Responsive */
        @media (max-width: 600px) {
            body {
                padding: 20px;
                font-size: 13px;
            }

            .content .row {
                flex-direction: column;
                padding: 8px 0;
            }

            .content .label {
                width: 100%;
                margin-bottom: 2px;
            }

            .signature-area {
                flex-direction: column;
                gap: 30px;
            }

            .signature-box .line {
                width: 150px;
            }

            .header .logo {
                font-size: 20px;
            }

            .header h1 {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Watermark -->
        <div class="watermark">DESA</div>

        <!-- Header -->
        <div class="header">
            <div class="logo">PEMERINTAH DESA</div>
            <div class="logo-sub">KECAMATAN SUKAMAKMUR</div>
            <h1>SURAT PERMOHONAN</h1>
            <div class="nomor">Nomor: {{ $pengajuan->id }}/DESA/{{ date('Y') }}</div>
            <div class="tanggal">
                Dikeluarkan di Desa Sukamakmur pada tanggal
                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </div>
        </div>

        <!-- Body Surat -->
        <div class="content">
            <div class="row">
                <div class="label">Nama Lengkap</div>
                <div class="value">: {{ $pengajuan->nama }}</div>
            </div>
            <div class="row">
                <div class="label">Nomor Telepon</div>
                <div class="value">: {{ $pengajuan->telepon }}</div>
            </div>
            <div class="row">
                <div class="label">Jenis Surat</div>
                <div class="value">: {{ $pengajuan->jenis_surat }}</div>
            </div>
            <div class="row">
                <div class="label">Tanggal Pengajuan</div>
                <div class="value">: {{ \Carbon\Carbon::parse($pengajuan->created_at)->translatedFormat('d F Y') }}</div>
            </div>
            <div class="row">
                <div class="label">Status</div>
                <div class="value">: <span class="status-badge">✓ DISETUJUI</span></div>
            </div>

            <div class="detail-box">
                <h4>📄 Detail Permohonan:</h4>
                <p>{{ $pengajuan->detail_permohonan }}</p>
            </div>

            @if($pengajuan->catatan_admin)
                <div style="margin-top: 10px; padding: 12px; background: #fff3cd; border: 1px solid #ffeeba; border-radius: 6px;">
                    <p style="font-size: 13px; color: #856404; margin: 0;">
                        <strong>Catatan Admin:</strong> {{ $pengajuan->catatan_admin }}
                    </p>
                </div>
            @endif
        </div>

        <!-- Tanda Tangan -->
        <div class="footer">
            <!-- Tanda Tangan -->
<div class="footer">
    <div class="signature-area">
        <!-- Kolom Kiri: Penandatangan -->
        <div class="signature-box">
            <p class="label">Mengetahui,</p>
            <div class="name-title">{{ $ttd['position'] ?? 'Kepala Desa' }}</div>
            <div class="position-text">{{ $ttd['position'] ?? 'Kepala Desa' }}</div>
            <div style="margin-top: 15px; min-height: 70px;">
                @if(isset($ttd['data']) && !empty($ttd['data']))
                    <img src="{{ $ttd['data'] }}" alt="Tanda Tangan" class="ttd-image">
                @else
                    <div class="line"></div>
                @endif
            </div>
            <div class="ttd-date">
                {{ $ttd['name'] ?? Auth::user()->name }}
            </div>
            <div class="ttd-date" style="font-size: 11px; color: #888; margin-top: 2px;">
                {{ isset($ttd['date']) ? \Carbon\Carbon::parse($ttd['date'])->translatedFormat('d F Y H:i') : \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
            </div>
        </div>

        <!-- Kolom Kanan: Pemohon (dengan jarak yang cukup) -->
        <div class="signature-box">
            <p class="label">Pemohon,</p>
            <div class="name-title">{{ $pengajuan->nama }}</div>
            <!-- Area kosong dengan tinggi minimal 60px untuk jarak -->
            <div style="min-height: 60px; display: flex; align-items: flex-end; justify-content: center; margin-top: 5px;">
                <div class="line"></div>
            </div>
            <div class="ttd-date" style="margin-top: 5px;">{{ $pengajuan->nama }}</div>
            <div class="ttd-date" style="font-size: 11px; color: #888; margin-top: 2px;">
                {{ \Carbon\Carbon::parse($pengajuan->created_at)->translatedFormat('d F Y') }}
            </div>
        </div>
    </div>

    <!-- Info Tanda Tangan Elektronik -->
    @if(isset($ttd['data']) && !empty($ttd['data']))
        <div class="ttd-info">
            <span class="icon">✅</span>
            <span class="text">
                <strong>Surat ini telah ditandatangani secara elektronik</strong> oleh
                <strong>{{ $ttd['name'] ?? 'Pejabat' }}</strong>
                pada tanggal {{ isset($ttd['date']) ? \Carbon\Carbon::parse($ttd['date'])->translatedFormat('d F Y H:i') : \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
            </span>
        </div>
    @endif

    <!-- QR Code (Simulasi) -->
    <div class="qr-section">
        <div class="qr-placeholder">
            <span>🔲 QR Code</span><br>
            <span style="font-size: 9px; color: #aaa;">Scan untuk verifikasi keaslian surat</span>
        </div>
    </div>

    <!-- Footer Bawah -->
    <div class="bottom-footer">
        <p>Dokumen ini dibuat secara elektronik dan sah tanpa tanda tangan basah</p>
        <p style="margin-top: 4px;">
            Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i:s') }}
        </p>
        <p style="margin-top: 4px; font-size: 10px; color: #bbb;">
            Sistem Informasi Surat Desa (SIDES) - {{ date('Y') }}
        </p>
    </div>
</div>

            <!-- Info Tanda Tangan Elektronik -->
            @if(isset($ttd['data']) && !empty($ttd['data']))
                <div class="ttd-info">
                    <span class="icon">✅</span>
                    <span class="text">
                        <strong>Surat ini telah ditandatangani secara elektronik</strong> oleh
                        <strong>{{ $ttd['name'] ?? 'Pejabat' }}</strong>
                        pada tanggal {{ isset($ttd['date']) ? \Carbon\Carbon::parse($ttd['date'])->translatedFormat('d F Y H:i') : \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
                    </span>
                </div>
            @endif

            <!-- QR Code (Simulasi) -->
            <div class="qr-section">
                <div class="qr-placeholder">
                    <span>🔲 QR Code</span><br>
                    <span style="font-size: 9px; color: #aaa;">Scan untuk verifikasi keaslian surat</span>
                </div>
            </div>

            <!-- Footer Bawah -->
            <div class="bottom-footer">
                <p>Dokumen ini dibuat secara elektronik dan sah tanpa tanda tangan basah</p>
                <p style="margin-top: 4px;">
                    Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i:s') }}
                </p>
                <p style="margin-top: 4px; font-size: 10px; color: #bbb;">
                    Sistem Informasi Surat Desa (SIDES) - {{ date('Y') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Tombol Cetak (Hanya muncul di browser, tidak saat print) --}}
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 999; display: flex; gap: 10px;">
        <button onclick="window.print()"
            style="padding: 12px 24px; background: #1a73e8; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            🖨️ Cetak / Download PDF
        </button>
        <button onclick="window.close()"
            style="padding: 12px 24px; background: #6c757d; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            ✕ Tutup
        </button>
    </div>

    <script>
        // Auto print jika parameter ada
        @if(request()->has('print'))
            window.onload = function() {
                setTimeout(function() {
                    window.print();
                }, 1000);
            }
        @endif

        // Shortcut Ctrl+P untuk print
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>
