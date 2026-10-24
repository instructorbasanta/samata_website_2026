<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasFactory, SoftDeletes;

    // The public form creates records; the admin panel only edits status and response
    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message', 'status', 'response',
    ];

    protected $attributes = [
        'status' => false,
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopePending($query)
    {
        return $query->where('status', false);
    }

    public function scopeResolved($query)
    {
        return $query->where('status', true);
    }
}
