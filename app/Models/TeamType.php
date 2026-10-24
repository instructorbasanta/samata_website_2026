<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class TeamType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'image', 'display_rank', 'description', 'status',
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
        static::creating(function (TeamType $teamType) {
            $teamType->created_by = auth()->id();
        });

        static::updating(function (TeamType $teamType) {
            $teamType->updated_by = auth()->id();
        });

        // Remove the image file only when the record is permanently deleted
        static::forceDeleted(function (TeamType $teamType) {
            $teamType->deleteImageFile();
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

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_rank')->orderBy('title');
    }

    /** Public URL of the image: $teamType->image_url */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function deleteImageFile(): void
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            Storage::disk('public')->delete($this->image);
        }
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }
}
