<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'gallery_category_id', 'title', 'slug', 'thumb_image', 'image',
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
        static::creating(function (Photo $photo) {
            $photo->created_by = auth()->id();
        });

        static::updating(function (Photo $photo) {
            $photo->updated_by = auth()->id();
        });

        // Delete both files only when the record is permanently deleted
        static::forceDeleted(function (Photo $photo) {
            static::deleteStoredFile($photo->image);
            static::deleteStoredFile($photo->thumb_image);
        });
    }

    /** withTrashed() keeps photos displayable even if their type is in the trash */
    public function galleryType()
    {
        return $this->belongsTo(GalleryType::class, 'gallery_category_id')->withTrashed();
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

    /* ---------- Image URLs ---------- */

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /** The uploaded thumbnail only */
    public function getThumbImageUrlAttribute(): ?string
    {
        return $this->thumb_image ? asset('storage/' . $this->thumb_image) : null;
    }

    /** Thumbnail if there is one, otherwise the main image (use this in lists) */
    public function getDisplayThumbUrlAttribute(): ?string
    {
        return $this->thumb_image_url ?? $this->image_url;
    }

    public static function deleteStoredFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
