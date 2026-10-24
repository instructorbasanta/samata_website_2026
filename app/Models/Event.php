<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'event_type_id', 'title', 'slug',
        'event_start_date', 'event_end_date',
        'event_start_time', 'event_end_time',
        'location', 'feature_image', 'display_rank',
        'short_description', 'description',
    ];

    protected $attributes = [
        'display_rank' => 0,
    ];

    protected $casts = [
        'event_start_date' => 'date',
        'event_end_date'   => 'date',
        'display_rank'     => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Event $event) {
            $event->created_by = auth()->id();
        });

        static::updating(function (Event $event) {
            $event->updated_by = auth()->id();
        });

        // Delete the image file only when the record is permanently deleted
        static::forceDeleted(function (Event $event) {
            $event->deleteImageFile();
        });
    }

    /** withTrashed() keeps events displayable even if their type is in the trash */
    public function eventType()
    {
        return $this->belongsTo(EventType::class)->withTrashed();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /* ---------- Scopes ---------- */

    public function scopeUpcoming($query)
    {
        return $query->whereDate('event_start_date', '>', today());
    }

    public function scopeOngoing($query)
    {
        return $query->whereDate('event_start_date', '<=', today())
            ->whereDate('event_end_date', '>=', today());
    }

    public function scopePast($query)
    {
        return $query->whereDate('event_end_date', '<', today());
    }

    /** For the public site: by rank, then soonest first */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_rank')->orderBy('event_start_date');
    }

    /* ---------- Accessors ---------- */

    /** upcoming | ongoing | past (based on dates) */
    public function getPeriodAttribute(): string
    {
        $today = today();

        if ($this->event_end_date->lt($today)) {
            return 'past';
        }
        if ($this->event_start_date->gt($today)) {
            return 'upcoming';
        }

        return 'ongoing';
    }

    /** "24 Oct 2026" or "24 Oct 2026 – 26 Oct 2026" */
    public function getDateRangeAttribute(): string
    {
        $start = $this->event_start_date;
        $end   = $this->event_end_date;

        if (! $start) {
            return '-';
        }
        if (! $end || $start->isSameDay($end)) {
            return $start->format('d M Y');
        }

        return $start->format('d M Y') . ' – ' . $end->format('d M Y');
    }

    /** "10:00 AM – 04:00 PM" */
    public function getTimeRangeAttribute(): string
    {
        $format = fn ($time) => $time ? Carbon::parse($time)->format('h:i A') : '-';

        return $format($this->event_start_time) . ' – ' . $format($this->event_end_time);
    }

    /** "H:i" values for <input type="time"> */
    public function getStartTimeInputAttribute(): ?string
    {
        return $this->event_start_time ? substr($this->event_start_time, 0, 5) : null;
    }

    public function getEndTimeInputAttribute(): ?string
    {
        return $this->event_end_time ? substr($this->event_end_time, 0, 5) : null;
    }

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
