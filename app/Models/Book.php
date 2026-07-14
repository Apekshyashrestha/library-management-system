<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // This allows mass assignment for these columns
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category_id',
        'faculty_id',
        'publisher',
        'publication_year',
        'total_copies',
        'available_copies',
        'price',
        'pages',
        'description',
        'cover_image',
        'source',
        'remarks',
        'accnofrom',
        'accnoto',

        'edition',
    ];


    public function getAvailableCopiesAttribute()
    {
        return $this->items()->whereDoesntHave('issue', function ($q) {
            $q->where('status', 'issued');
        })->count();
    }
    public function items()
    {
        return $this->hasMany(BooksItem::class);
    }
    public function category()
    {
        return $this->belongsTo(ItemCategory::class);
    }
    public function faculty()
    {
        return $this->belongsTo(Department::class);
    }
}
