<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model {
    protected $fillable = ['key', 'value'];

    protected $casts = ['value' => 'array'];

    public static function get($key, $default = null) {
        return static::where('key', $key)->first()?->value ?? $default;
    }
}