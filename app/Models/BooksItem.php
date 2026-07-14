<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BooksItem extends Model
{
    use HasFactory;
    protected $fillable = ['book_id', 'barcode', 'accnofrom', 'accnoto', 'last_printed_at'];

    protected $casts = [
        'last_printed_at' => 'datetime',
    ];


    public function book()
    {
        return $this->belongsTo(Book::class);
    }

public function issue()
{
    return $this->hasOne(Issue::class, 'book_id')->latest();
}

}
