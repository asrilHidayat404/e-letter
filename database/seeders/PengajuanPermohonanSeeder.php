<?php

namespace Database\Seeders;

use App\Models\PengajuanPermohonan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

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
            'Surat Keterangan Kematian',
        ];

        $status = ['diajukan', 'divalidasi', 'disetujui', 'ditolak'];

        $dataPengaju = [

            ['nama' => User::find(3)->name, 'telepon' => '081234567910'],
        ];

        $detailPermohonan = [
            'Surat Keterangan Kematian' => [
                'Saya mengajukan surat keterangan kematian untuk orang tua saya yang meninggal pada tanggal 5 Januari 2024 di rumah karena sakit tua.',
                'Untuk keperluan pengurusan warisan dan administrasi kepesertaan BPJS, saya membutuhkan surat keterangan kematian saudara saya.',
                'Pengajuan surat keterangan kematian untuk keluarga yang meninggal pada tanggal 25 Desember 2023.',
            ],

        ];

        $totalData = 1;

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
                'pengaju_id' => 3,
                'status' => "disetujui",
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);
        }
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
}
