<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CirculationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'issue_id',
        'student_id',
        'book_item_id',
        'book_id',
        'admin_id',
        'action',
        'student_name',
        'student_roll_no',
        'book_title',
        'barcode',
        'admin_name',
        'issued_at',
        'due_date',
        'returned_at',
        'fine_amount',
        'fine_days_late',
        'remarks',
    ];

    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function bookItem()
    {
        return $this->belongsTo(BooksItem::class, 'book_item_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
