<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class GalleryType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'feature_image',
        'short_description', 'description', 'status',
    ];

    protected $attributes = [
        'status' => true,
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (GalleryType $type) {
            $type->created_by = auth()->id();
        });

        static::updating(function (GalleryType $type) {
            $type->updated_by = auth()->id();
        });

        // Delete the image file only when the record is permanently deleted
        static::forceDeleted(function (GalleryType $type) {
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

    public function scopeActive($query)
    {
        return $query->where('status', true);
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

    public function photos()
    {
        return $this->hasMany(Photo::class, 'gallery_category_id');
    }
}
