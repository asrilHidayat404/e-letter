<?php
// database/seeders/SuratTemplateSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SuratTemplate;

class SuratTemplateSeeder extends Seeder
{
    public function run()
    {
        SuratTemplate::updateOrCreate(
            ['jenis_surat' => 'Surat Keterangan Kematian'],
            [
                'nama_template' => 'Surat Keterangan Kematian',
                'ttd_position' => 'right',
                'content' => '
                    <div class="header">
                        <div class="logo-container">
                            <img src="{{ asset("image/logo-sumenep-hitam.png") }}" alt="Logo" style="width:60px;height:auto;">
                            <div style="text-align:center;">
                                <div style="font-size:14pt;font-weight:bold;">PEMERINTAH KABUPATEN SUMENEP</div>
                                <div style="font-size:12pt;font-weight:bold;">KECAMATAN PASONGSONGAN</div>
                                <div style="font-size:12pt;font-weight:bold;">KEPALA DESA CAMPAKA</div>
                            </div>
                        </div>
                        <div style="text-align:center;font-size:9pt;color:#333;margin:3px 0 8px 0;">
                            Kantor : Jl. Raya Campaka Pasongsongan Sumenep Kode Pos 69457<br>
                            Email : desacampakakkn18@gmail.com<br>
                            http://desacampakapasongsongan.blogspot.co.id
                        </div>
                        <div style="text-align:center;border-bottom:3px double #000;padding-bottom:15px;margin-bottom:20px;">
                            <div style="font-size:10pt;font-weight:bold;text-decoration:underline;letter-spacing:3px;">PASONGSONGAN</div>
                            <h1 style="font-size:18pt;font-weight:bold;text-transform:uppercase;letter-spacing:2px;margin:5px 0;">SURAT KETERANGAN KEMATIAN</h1>
                            <div style="font-size:11pt;font-weight:bold;">NOMOR : 470/ /314.104/VII/2026</div>
                        </div>
                    </div>

                    <div style="margin:15px 0;">
                        <p style="text-align:justify;margin-bottom:10px;text-indent:30px;">
                            Yang bertanda tangan di bawah ini Kami Kepala Desa Campaka Kecamatan Pasongsongan Kabupaten Sumenep Menerangkan dengan sebenarnya bahwa :
                        </p>

                        <table style="width:100%;border-collapse:collapse;margin:10px 0;">
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Nama</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $nama }}</td>
                            </tr>
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Tempat tanggal Lahir</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $tempat_lahir }}, {{ $tanggal_lahir }}</td>
                            </tr>
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Nik</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $nik }}</td>
                            </tr>
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Warga Negara</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $warga_negara ?? "Indonesia" }}</td>
                            </tr>
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Pekerjaan</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $pekerjaan }}</td>
                            </tr>
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Alamat</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $alamat }}</td>
                            </tr>
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Telah Meninggal Dunia</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $tanggal_meninggal }}</td>
                            </tr>
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Hari/Tanggal</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $hari_meninggal }}</td>
                            </tr>
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Tempat kematian</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $tempat_kematian }}</td>
                            </tr>
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Sebab Kematian</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $sebab_meninggal }}</td>
                            </tr>
                            <tr style="border-bottom:1px dashed #e0e0e0;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Yang Melaporkan</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $yang_melaporkan }}</td>
                            </tr>
                            <tr style="border-bottom:none;">
                                <td style="padding:4px 6px;width:180px;font-weight:600;padding-left:10px;">Keterangan Visum</td>
                                <td style="padding:4px 6px;width:20px;text-align:center;">:</td>
                                <td style="padding:4px 6px;font-weight:500;">{{ $keterangan_visum ?? "-" }}</td>
                            </tr>
                        </table>

                        <p style="text-align:justify;margin:15px 0 20px 0;text-indent:30px;">
                            Demikian surat keterangan ini dibuat atas permintaan yang bersangkutan dan untuk dipergunakan sebagaimana mestinya.
                        </p>

                        <div style="text-align:right;font-weight:bold;margin-top:20px;">
                            Campaka, {{ \Carbon\Carbon::now()->translatedFormat("d F Y") }}
                        </div>
                    </div>

                    {{ ttd }}
                ',
                'css' => '
                    * { margin: 0; padding: 0; box-sizing: border-box; }
                    body { font-family: "Times New Roman", Arial, serif; padding: 40px; color: #1a1a1a; background: white; font-size: 12pt; line-height: 1.5; }
                    .container { max-width: 900px; margin: 0 auto; }
                    .header { text-align: center; border-bottom: 3px double #1a1a1a; padding-bottom: 15px; margin-bottom: 20px; }
                    .logo-container { display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 5px; }
                    .ttd-container { margin-top: 30px; page-break-inside: avoid; text-align: right; }
                    .ttd-container .ttd-wrapper { display: inline-block; text-align: center; min-width: 220px; }
                    .ttd-container .ttd-wrapper img { max-height: 70px; margin: 10px auto; display: block; }
                    .ttd-container .ttd-wrapper .ttd-line { border-bottom: 1.5px solid #333; width: 220px; margin: 0 auto; }
                    .ttd-container .ttd-wrapper .ttd-name { font-weight: bold; font-size: 12pt; margin-top: 3px; }
                    .ttd-container .ttd-wrapper .ttd-nip { font-size: 10pt; color: #555; }
                    @media print { body { padding: 20px; margin: 0; } .no-print { display: none !important; } }
                    @page { margin: 20mm; size: A4; }
                ',
            ]
        );
    }
}
