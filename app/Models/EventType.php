<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class EventType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'feature_image', 'display_rank',
        'short_description', 'description',
    ];

    protected $attributes = [
        'display_rank' => 0,
    ];

    protected $casts = [
        'display_rank' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (EventType $type) {
            $type->created_by = auth()->id();
        });

        static::updating(function (EventType $type) {
            $type->updated_by = auth()->id();
        });

        // Delete the image file only when the record is permanently deleted
        static::forceDeleted(function (EventType $type) {
            $type->deleteImageFile();
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_rank')->orderBy('title');
    }

    /** $type->feature_image_url */
    public function getFeatureImageUrlAttribute(): ?string
    {
        return $this->feature_image ? asset('storage/' . $this->feature_image) : null;
    }

    public function deleteImageFile(): void
    {
        if ($this->feature_image && Storage::disk('public')->exists($this->feature_image)) {
            Storage::disk('public')->delete($this->feature_image);
        }
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
