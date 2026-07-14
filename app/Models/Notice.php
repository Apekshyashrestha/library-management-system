<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $fillable = [
        'title',
        'message',
        'file_path',
        'type',
        'is_banner',
        'is_active',
        'published_at',
    ];

    protected $casts = [
        'is_banner'    => 'boolean',
        'is_active'    => 'boolean',
        'published_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
