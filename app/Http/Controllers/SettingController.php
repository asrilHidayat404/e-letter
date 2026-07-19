<?php
// app/Http/Controllers/SettingController.php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /**
     * Display settings page
     */
    public function index()
    {
        $groups = Setting::select('group')
            ->distinct()
            ->orderBy('group')
            ->get()
            ->pluck('group');

        $settings = [];
        foreach ($groups as $group) {
            $settings[$group] = Setting::getByGroup($group);
        }

        return view('settings.index', compact('settings', 'groups'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        try {
            $settings = $request->except(['_token', '_method']);

            foreach ($settings as $key => $value) {
                $setting = Setting::where('key', $key)->first();

                if ($setting) {
                    // Handle file upload
                    if ($setting->type === 'file' && $request->hasFile($key)) {
                        $file = $request->file($key);
                        $path = $file->store('settings', 'public');

                        // Hapus file lama
                        if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                            Storage::disk('public')->delete($setting->value);
                        }

                        $value = $path;
                    }

                    // Handle boolean
                    if ($setting->type === 'boolean') {
                        $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                    }

                    $setting->value = $value;
                    $setting->save();

                    // Clear cache
                    Cache::forget('setting_' . $key);
                }
            }

            return redirect()
                ->route('settings.index')
                ->with('success', 'Pengaturan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal memperbarui pengaturan: ' . $e->getMessage());
        }
    }

    /**
     * Reset settings to default
     */
    public function reset()
    {
        try {
            // Hapus semua setting
            Setting::truncate();

            // Panggil seeder
            $this->call(\SettingSeeder::class);

            // Clear all caches
            Cache::flush();

            return redirect()
                ->route('settings.index')
                ->with('success', 'Pengaturan berhasil direset ke default.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal reset pengaturan: ' . $e->getMessage());
        }
    }

    /**
     * Upload logo
     */
    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $file = $request->file('logo');
        $path = $file->store('settings/logo', 'public');

        // Hapus logo lama
        $oldLogo = Setting::get('app_logo');
        if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }

        Setting::set('app_logo', $path, 'appearance', 'file', 'Logo Aplikasi');

        return response()->json([
            'success' => true,
            'message' => 'Logo berhasil diupload.',
            'path' => Storage::url($path),
        ]);
    }
}
