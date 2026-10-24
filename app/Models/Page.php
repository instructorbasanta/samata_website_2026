<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Page extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'page_type_id', 'title', 'slug', 'feature_image',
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
        static::creating(function (Page $page) {
            $page->created_by = auth()->id();
        });

        static::updating(function (Page $page) {
            $page->updated_by = auth()->id();
        });

        // Delete the image file only when the record is permanently deleted
        static::forceDeleted(function (Page $page) {
            $page->deleteImageFile();
        });
    }

    /** withTrashed() keeps pages displayable even if their type is in the trash */
    public function pageType()
    {
        return $this->belongsTo(PageType::class)->withTrashed();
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

    /** $page->feature_image_url */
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
}
