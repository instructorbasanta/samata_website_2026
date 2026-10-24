<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PageType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'slug', 'status'];

    protected $attributes = [
        'status' => false,
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (PageType $pageType) {
            $pageType->created_by = auth()->id();
        });

        static::updating(function (PageType $pageType) {
            $pageType->updated_by = auth()->id();
        });

        // DB cascade would skip model events, so remove pages (and their images) through Eloquent first
        static::forceDeleting(function (PageType $type) {
            $type->pages()->withTrashed()->get()->each->forceDelete();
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

    public function pages()
    {
        return $this->hasMany(Page::class);
    }


}
