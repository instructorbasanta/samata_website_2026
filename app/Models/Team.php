<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Team extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'team_type_id', 'name', 'designation', 'academic_qualification',
        'display_rank', 'feature_image', 'short_description',
        'description', 'status',
    ];

    protected $attributes = [
        'display_rank' => 0,
        'status'       => true,
    ];

    protected $casts = [
        'display_rank' => 'integer',
        'status'       => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Team $team) {
            $team->created_by = auth()->id();
        });

        static::updating(function (Team $team) {
            $team->updated_by = auth()->id();
        });

        // Delete the image file only when the record is permanently deleted
        static::forceDeleted(function (Team $team) {
            $team->deleteImageFile();
        });
    }

    /** withTrashed() keeps members displayable even if their type is in the trash */
    public function teamType()
    {
        return $this->belongsTo(TeamType::class)->withTrashed();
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
        return $query->orderBy('display_rank')->orderBy('name');
    }

    /** $team->feature_image_url */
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
