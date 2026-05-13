<?php

namespace Modules\Settings\Models;

use Illuminate\Database\Eloquent\Model;

class SystemConfig extends Model
{
    protected $table = 'system_configs';

    protected $fillable = [
        'config_key',
        'config_value',
        'category',
        'data_type',
        'is_encrypted',
    ];

    protected $casts = [
        'is_encrypted' => 'boolean',
    ];

    /**
     * Get config by key
     */
    public static function getConfig($key, $default = null)
    {
        $config = self::where('config_key', $key)->first();
        if (!$config) {
            return $default;
        }

        if ($config->is_encrypted) {
            return decrypt($config->config_value);
        }

        return $config->config_value;
    }

    /**
     * Set config value
     */
    public static function setConfig($key, $value, $category = 'general', $dataType = 'string', $encrypt = false)
    {
        if ($encrypt) {
            $value = encrypt($value);
        }

        return self::updateOrCreate(
            ['config_key' => $key],
            [
                'config_value' => $value,
                'category' => $category,
                'data_type' => $dataType,
                'is_encrypted' => $encrypt,
            ]
        );
    }
}
