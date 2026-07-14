<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemCategory extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'code'];

    public function books()
    {
        return $this->hasMany(Book::class, 'category_id');
    }
}
