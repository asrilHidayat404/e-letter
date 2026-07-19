<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
            // PengajuanPermohonanSeeder::class, // Tambahkan ini
            SettingSeeder::class, // Tambahkan ini
            // SuratTemplateSeeder::class, // Tambahkan ini
        ]);
    }
}
