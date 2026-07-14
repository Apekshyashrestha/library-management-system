<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatronFineRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'patron_type',
        'fine_per_day',
        'issue_days',
        'max_items',
        'description',
    ];

    protected $casts = [
        'patron_type' => 'string',
    ];
}
