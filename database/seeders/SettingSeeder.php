<?php
// database/seeders/SettingSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            // General Settings
            [
                'key' => 'app_name',
                'value' => 'SIPANDU DESA',
                'group' => 'general',
                'type' => 'text',
                'label' => 'Nama Aplikasi',
                'order' => 1,
            ],
            [
                'key' => 'app_description',
                'value' => 'Sistem Informasi Pelayanan Surat Desa',
                'group' => 'general',
                'type' => 'textarea',
                'label' => 'Deskripsi Aplikasi',
                'order' => 2,
            ],

            // Security Settings
            [
                'key' => 'register_enabled',
                'value' => true,
                'group' => 'security',
                'type' => 'boolean',
                'label' => 'Aktifkan Registrasi',
                'order' => 1,
                'options' => ['true' => 'Ya', 'false' => 'Tidak'],
            ],
            [
                'key' => 'login_enabled',
                'value' => true,
                'group' => 'security',
                'type' => 'boolean',
                'label' => 'Aktifkan Login',
                'order' => 2,
                'options' => ['true' => 'Ya', 'false' => 'Tidak'],
            ],
            [
                'key' => 'max_login_attempts',
                'value' => 5,
                'group' => 'security',
                'type' => 'number',
                'label' => 'Maksimal Percobaan Login',
                'order' => 3,
            ],

            // Appearance Settings
            [
                'key' => 'app_logo',
                'value' => null,
                'group' => 'appearance',
                'type' => 'file',
                'label' => 'Logo Aplikasi',
                'order' => 1,
            ],
            [
                'key' => 'app_favicon',
                'value' => null,
                'group' => 'appearance',
                'type' => 'file',
                'label' => 'Favicon',
                'order' => 2,
            ],
            [
                'key' => 'primary_color',
                'value' => '#3b82f6',
                'group' => 'appearance',
                'type' => 'color',
                'label' => 'Warna Utama',
                'order' => 3,
            ],

            // Notification Settings
            [
                'key' => 'email_notification',
                'value' => true,
                'group' => 'notification',
                'type' => 'boolean',
                'label' => 'Notifikasi Email',
                'order' => 1,
                'options' => ['true' => 'Ya', 'false' => 'Tidak'],
            ],
            [
                'key' => 'whatsapp_notification',
                'value' => true,
                'group' => 'notification',
                'type' => 'boolean',
                'label' => 'Notifikasi WhatsApp',
                'order' => 2,
                'options' => ['true' => 'Ya', 'false' => 'Tidak'],
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
