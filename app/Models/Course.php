<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_level_id', 'title', 'slug', 'feature_image',
        'display_rank', 'short_description', 'description', 'status',
    ];

    protected $attributes = [
        'display_rank' => 0,
        'status'       => false,
    ];

    protected $casts = [
        'display_rank' => 'integer',
        'status'       => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Course $course) {
            $course->created_by = auth()->id();
        });

        static::updating(function (Course $course) {
            $course->updated_by = auth()->id();
        });

        // Delete the image file only when the record is permanently deleted
        static::forceDeleted(function (Course $course) {
            $course->deleteImageFile();
        });
    }

    /** withTrashed() keeps courses displayable even if their level is in the trash */
    public function courseLevel()
    {
        return $this->belongsTo(CourseLevel::class)->withTrashed();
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

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_rank')->orderBy('title');
    }

    /** $course->feature_image_url */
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
