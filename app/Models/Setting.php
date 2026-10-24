<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'key', 'value', 'status'];

    protected $casts = [
        'status' => 'boolean',
    ];

    protected static function booted(): void
    {
        // Fill audit columns automatically
        static::creating(function (Setting $setting) {
            $setting->created_by = auth()->id();
        });

        static::updating(function (Setting $setting) {
            $setting->updated_by = auth()->id();
        });

        // Keep the settings cache fresh
        static::saved(fn () => Cache::forget('settings.all'));
        static::deleted(fn () => Cache::forget('settings.all'));
        static::restored(fn () => Cache::forget('settings.all'));
        static::forceDeleted(fn () => Cache::forget('settings.all'));
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Read a setting anywhere: Setting::getValue('school_phone', 'N/A')
     */
    public static function getValue(string $key, $default = null)
    {
        $all = Cache::rememberForever('settings.all', function () {
            return static::active()->pluck('value', 'key')->all();
        });

        return $all[$key] ?? $default;
    }
}
