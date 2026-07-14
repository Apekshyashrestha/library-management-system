<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FineRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'fine_per_day',
        'issue_days',
        'max_items',
        'description',
    ];

    /**
     * Each fine rule belongs to a category
     */
    public function category()
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }
}
