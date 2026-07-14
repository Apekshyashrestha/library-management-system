<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CirculationRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'patron_category_id',
        'item_category_id',
        'max_items',
        'issue_days',
        'fine_per_day',
        'description',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function patronCategory()
    {
        return $this->belongsTo(Category::class, 'patron_category_id');
    }

    public function itemCategory()
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }
}
