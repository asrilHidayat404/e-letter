<?php
// app/Models/Setting.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
        'options',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'options' => 'array',
        'value' => 'json',
    ];

    /**
     * Get setting value by key
     */
    public static function get($key, $default = null)
    {
        // Cek dari cache dulu
        $cacheKey = 'setting_' . $key;

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $setting = self::where('key', $key)->first();

        if (!$setting) {
            return $default;
        }

        $value = $setting->value;

        // Cache value
        Cache::put($cacheKey, $value, 60 * 24 * 30); // 30 hari

        return $value;
    }

    /**
     * Set setting value
     */
    public static function set($key, $value, $group = 'general', $type = 'text', $label = null)
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group,
                'type' => $type,
                'label' => $label ?? ucfirst(str_replace('_', ' ', $key)),
            ]
        );

        // Clear cache
        Cache::forget('setting_' . $key);

        return $setting;
    }

    /**
     * Get all settings by group
     */
    public static function getByGroup($group)
    {
        return self::where('group', $group)
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
    }

    /**
     * Get all settings as key-value array
     */
    public static function getAll()
    {
        $settings = self::all();
        $result = [];

        foreach ($settings as $setting) {
            $result[$setting->key] = $setting->value;
        }

        return $result;
    }
}
