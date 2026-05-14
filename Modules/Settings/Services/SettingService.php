<?php

namespace Modules\Settings\Services;

use Modules\Settings\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    const CACHE_PREFIX = 'settings_';
    const CACHE_TTL = 3600; // 1 hour

    /**
     * Get setting by key
     */
    public function get($key, $default = null)
    {
        $cacheKey = self::CACHE_PREFIX . $key;

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($key, $default) {
            $setting = Setting::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Get settings by group
     */
    public function getGroupedSettings($group)
    {
        $cacheKey = self::CACHE_PREFIX . 'group_' . $group;

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($group) {
            return Setting::where('group', $group)->pluck('value', 'key')->toArray();
        });
    }

    /**
     * Set setting value
     */
    public function set($key, $value, $group = 'general', $type = 'string')
    {
        Setting::setSetting($key, $value, $group, $type);
        $this->clearCache($key);
        $this->clearCache('group_' . $group);

        return true;
    }

    /**
     * Get all settings
     */
    public function getAll()
    {
        return Setting::all()->groupBy('group')->map(function ($items) {
            return $items->pluck('value', 'key');
        });
    }

    /**
     * Clear cache
     */
    public function clearCache($key)
    {
        Cache::forget(self::CACHE_PREFIX . $key);
    }

    /**
     * Clear all settings cache
     */
    public function clearAllCache()
    {
        Cache::flush();
    }
}
