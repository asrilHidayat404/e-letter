<?php

namespace Database\Seeders;

use App\Models\PengajuanPermohonan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PengajuanPermohonanSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::whereIn('role_id', [2, 3])->get();

        if ($users->isEmpty()) {
            $user = User::create([
                'name' => 'User Default',
                'email' => 'user@example.com',
                'password' => bcrypt('password'),
                'nomor_telepon' => '081234567890',
                'role_id' => 2,
            ]);
            $users = collect([$user]);
        }

        $jenisSurat = [
            'Surat Keterangan Domisili',
            'Surat Keterangan Usaha',
            'Surat Keterangan Tidak Mampu',
            'Surat Keterangan Kelahiran',
            'Surat Keterangan Kematian',
            'Surat Keterangan Pindah',
            'Surat Keterangan Nikah',
            'Surat Keterangan Catatan Kepolisian',
            'Surat Keterangan Sehat',
            'Surat Keterangan Beda Nama',
        ];

        $status = ['diajukan', 'divalidasi', 'disetujui', 'ditolak'];

        $dataPengaju = [
            ['nama' => 'Ahmad Fauzi', 'telepon' => '081234567891'],
            ['nama' => 'Siti Rahayu', 'telepon' => '081234567892'],
            ['nama' => 'Budi Santoso', 'telepon' => '081234567893'],
            ['nama' => 'Dewi Lestari', 'telepon' => '081234567894'],
            ['nama' => 'Eko Prasetyo', 'telepon' => '081234567895'],
            ['nama' => 'Fitriani', 'telepon' => '081234567896'],
            ['nama' => 'Gilang Ramadhan', 'telepon' => '081234567897'],
            ['nama' => 'Hesti Puspita', 'telepon' => '081234567898'],
            ['nama' => 'Irfan Hakim', 'telepon' => '081234567899'],
            ['nama' => 'Juwita Sari', 'telepon' => '081234567900'],
            ['nama' => 'Kurniawan', 'telepon' => '081234567901'],
            ['nama' => 'Lina Marlina', 'telepon' => '081234567902'],
            ['nama' => 'Muhammad Ali', 'telepon' => '081234567903'],
            ['nama' => 'Nina Suryani', 'telepon' => '081234567904'],
            ['nama' => 'Oki Setiawan', 'telepon' => '081234567905'],
            ['nama' => 'Putri Amelia', 'telepon' => '081234567906'],
            ['nama' => 'Qori Azizah', 'telepon' => '081234567907'],
            ['nama' => 'Rudi Hartono', 'telepon' => '081234567908'],
            ['nama' => 'Susi Susanti', 'telepon' => '081234567909'],
            ['nama' => 'Taufik Hidayat', 'telepon' => '081234567910'],
        ];

        $detailPermohonan = [
            'Surat Keterangan Domisili' => [
                'Saya mengajukan surat keterangan domisili untuk keperluan administrasi bank. Alamat yang tertera adalah Jl. Merdeka No. 123, RT 01 RW 02, Kelurahan Sukamaju, Kecamatan Sukabumi.',
                'Untuk keperluan pendaftaran sekolah anak, saya membutuhkan surat keterangan domisili. Alamat Jl. Pendidikan No. 45, RT 03 RW 05, Kelurahan Maju Jaya.',
                'Pengajuan surat domisili untuk keperluan pembuatan NPWP. Alamat Jl. Pajak No. 67, RT 02 RW 03, Kelurahan Sejahtera.',
            ],
            'Surat Keterangan Usaha' => [
                'Saya mengajukan surat keterangan usaha untuk toko kelontong "Maju Jaya" yang beralamat di Jl. Pasar No. 8. Usaha ini sudah berjalan selama 3 tahun.',
                'Untuk keperluan pengajuan pinjaman modal usaha ke bank, saya membutuhkan surat keterangan usaha. Usaha yang saya jalankan adalah warung makan "Sedap Rasa".',
                'Pengajuan surat keterangan usaha untuk usaha kerajinan tangan "Kreasi Nusantara" yang beralamat di Jl. Kerajinan No. 12.',
            ],
            'Surat Keterangan Tidak Mampu' => [
                'Saya mengajukan surat keterangan tidak mampu untuk keperluan bantuan sosial dan beasiswa anak. Penghasilan rata-rata Rp 500.000 per bulan.',
                'Untuk keperluan pengajuan BPJS Kesehatan gratis, saya membutuhkan surat keterangan tidak mampu. Saat ini saya bekerja sebagai buruh harian lepas.',
                'Pengajuan surat keterangan tidak mampu untuk keperluan bantuan rumah tidak layak huni (RTLH) dari pemerintah daerah.',
            ],
            'Surat Keterangan Kelahiran' => [
                'Saya mengajukan surat keterangan kelahiran untuk anak saya yang lahir pada tanggal 15 Januari 2024 di Rumah Sakit Umum Daerah.',
                'Untuk keperluan pembuatan akta kelahiran, saya membutuhkan surat keterangan kelahiran anak saya yang lahir pada 20 Februari 2024.',
                'Pengajuan surat keterangan kelahiran untuk bayi yang lahir pada tanggal 10 Maret 2024 di rumah sakit swasta.',
            ],
            'Surat Keterangan Kematian' => [
                'Saya mengajukan surat keterangan kematian untuk orang tua saya yang meninggal pada tanggal 5 Januari 2024 di rumah karena sakit tua.',
                'Untuk keperluan pengurusan warisan dan administrasi kepesertaan BPJS, saya membutuhkan surat keterangan kematian saudara saya.',
                'Pengajuan surat keterangan kematian untuk keluarga yang meninggal pada tanggal 25 Desember 2023.',
            ],
            'Surat Keterangan Pindah' => [
                'Saya mengajukan surat keterangan pindah karena akan pindah domisili ke kota lain untuk pekerjaan. Alamat tujuan: Jl. Pindah No. 9, Jakarta.',
                'Untuk keperluan pindah alamat di KTP dan administrasi lainnya, saya membutuhkan surat keterangan pindah.',
                'Pengajuan surat keterangan pindah karena menikah dan akan tinggal bersama suami di alamat baru.',
            ],
            'Surat Keterangan Nikah' => [
                'Saya mengajukan surat keterangan nikah untuk keperluan administrasi pernikahan di KUA. Rencana pernikahan pada bulan Juni 2024.',
                'Untuk keperluan pengajuan pernikahan secara resmi dan pencatatan di Kantor Urusan Agama.',
                'Pengajuan surat keterangan nikah untuk melengkapi berkas pernikahan dan administrasi kependudukan.',
            ],
            'Surat Keterangan Catatan Kepolisian' => [
                'Saya mengajukan surat keterangan catatan kepolisian untuk keperluan melamar pekerjaan di perusahaan swasta sebagai security.',
                'Untuk keperluan pengajuan visa ke luar negeri, saya membutuhkan surat keterangan catatan kepolisian (SKCK).',
                'Pengajuan surat keterangan catatan kepolisian untuk keperluan administrasi dan persyaratan kerja.',
            ],
            'Surat Keterangan Sehat' => [
                'Saya mengajukan surat keterangan sehat untuk keperluan pendaftaran kuliah di universitas. Surat harus menyatakan bahwa saya dalam keadaan sehat jasmani dan rohani.',
                'Untuk keperluan melamar pekerjaan, saya membutuhkan surat keterangan sehat dari puskesmas setempat.',
                'Pengajuan surat keterangan sehat untuk keperluan mengikuti program pelatihan dan sertifikasi.',
            ],
            'Surat Keterangan Beda Nama' => [
                'Saya mengajukan surat keterangan beda nama untuk menunjukkan bahwa nama pada ijazah dan nama pada KTP adalah orang yang sama.',
                'Untuk keperluan administrasi dan legalisasi dokumen, saya membutuhkan surat keterangan beda nama.',
                'Pengajuan surat keterangan beda nama karena ada perbedaan penulisan nama pada dokumen-dokumen penting.',
            ],
        ];

        $totalData = 50;

        for ($i = 0; $i < $totalData; $i++) {
            $user = $users->random();
            $pengaju = $dataPengaju[array_rand($dataPengaju)];
            $jenis = $jenisSurat[array_rand($jenisSurat)];

            $detailList = $detailPermohonan[$jenis] ?? ['Detail permohonan untuk keperluan administrasi.'];
            $detail = $detailList[array_rand($detailList)];
            $status = $this->getRandomStatus($status);

            $createdAt = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
            $updatedAt = $createdAt;
            if ($status != 'diajukan') {
                $updatedAt = $createdAt->copy()->addHours(rand(1, 12));
            }

            // SOLUSI: Isi ktp dengan string kosong atau nama file dummy
            $ktpFile = '';
            // Atau bisa juga dengan nama file dummy
            // $ktpFile = 'ktp/dummy_' . $i . '.jpg';

            // Jika ingin beberapa data memiliki file KTP (30%)
            if (rand(1, 100) <= 30) {
                $ktpFile = 'ktp/ktp_' . $i . '.jpg';
            }

            PengajuanPermohonan::create([
                'nama' => $pengaju['nama'],
                'telepon' => $pengaju['telepon'],
                'ktp' => $ktpFile, // Tidak null
                'jenis_surat' => $jenis,
                'detail_permohonan' => $detail,
                'pengaju_id' => $user->id_user,
                'status' => $status,
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);
        }

        $this->createTestData($users);
    }

    private function getRandomStatus($statuses)
    {
        $weights = [
            'diajukan' => 30,
            'divalidasi' => 20,
            'disetujui' => 35,
            'ditolak' => 15,
        ];

        $random = rand(1, 100);
        $cumulative = 0;

        foreach ($weights as $status => $weight) {
            $cumulative += $weight;
            if ($random <= $cumulative) {
                return $status;
            }
        }

        return 'diajukan';
    }

    private function createTestData($users)
    {
        $user = $users->first();

        // Data test dengan KTP kosong
        PengajuanPermohonan::create([
            'nama' => 'Test Pengajuan 1',
            'telepon' => '081234567999',
            'ktp' => '', // String kosong
            'jenis_surat' => 'Surat Keterangan Domisili',
            'detail_permohonan' => 'Ini adalah data test untuk pengajuan dengan status diajukan.',
            'pengaju_id' => $user->id_user ?? 1,
            'status' => 'diajukan',
            'created_at' => Carbon::now()->subHours(2),
        ]);

        // Data test dengan file KTP
        PengajuanPermohonan::create([
            'nama' => 'Test Pengajuan 5',
            'telepon' => '081234567995',
            'ktp' => 'ktp/sample_ktp.jpg',
            'jenis_surat' => 'Surat Keterangan Kematian',
            'detail_permohonan' => 'Data test dengan file KTP yang sudah diupload.',
            'pengaju_id' => $user->id_user ?? 1,
            'status' => 'disetujui',
            'created_at' => Carbon::now()->subDays(5),
            'updated_at' => Carbon::now()->subDays(3),
        ]);
    }
}
