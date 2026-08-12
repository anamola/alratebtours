<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static $cache = [];

    public static function getValue(string $key, $default = null)
    {
        if (!array_key_exists($key, static::$cache)) {
            $row = static::where('key', $key)->first();
            static::$cache[$key] = $row ? json_decode($row->value, true) : null;
        }

        return static::$cache[$key] ?? $default;
    }

    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => json_encode($value, JSON_UNESCAPED_UNICODE)]
        );

        static::$cache[$key] = $value;
    }

    public static function contact(): array
    {
        return static::getValue('contact', config('rateb_contact', []));
    }

    public static function flushCache(): void
    {
        static::$cache = [];
    }
}
