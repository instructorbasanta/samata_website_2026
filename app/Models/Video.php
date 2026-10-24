<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'url', 'feature_image',
        'short_description', 'description', 'status',
    ];

    protected $attributes = [
        'status' => false,
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Video $video) {
            $video->created_by = auth()->id();
        });

        static::updating(function (Video $video) {
            $video->updated_by = auth()->id();
        });

        // Delete the image file only when the record is permanently deleted
        static::forceDeleted(function (Video $video) {
            $video->deleteImageFile();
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

    /* ---------- YouTube helpers ---------- */

    /** 11-character YouTube ID from watch, youtu.be, embed, shorts or live URLs; null for other links */
    public function getYoutubeIdAttribute(): ?string
    {
        $pattern = '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~i';

        return preg_match($pattern, (string) $this->url, $matches) ? $matches[1] : null;
    }

    /** Privacy-enhanced embed URL, or null when the link is not YouTube */
    public function getEmbedUrlAttribute(): ?string
    {
        return $this->youtube_id
            ? 'https://www.youtube-nocookie.com/embed/' . $this->youtube_id
            : null;
    }

    /* ---------- Images ---------- */

    /** The uploaded image only */
    public function getFeatureImageUrlAttribute(): ?string
    {
        return $this->feature_image ? asset('storage/' . $this->feature_image) : null;
    }

    /** Uploaded image, else the YouTube thumbnail, else null (use this in lists) */
    public function getDisplayImageUrlAttribute(): ?string
    {
        if ($this->feature_image) {
            return $this->feature_image_url;
        }

        return $this->youtube_id
            ? 'https://img.youtube.com/vi/' . $this->youtube_id . '/hqdefault.jpg'
            : null;
    }

    public function deleteImageFile(): void
    {
        if ($this->feature_image && Storage::disk('public')->exists($this->feature_image)) {
            Storage::disk('public')->delete($this->feature_image);
        }
    }
}
