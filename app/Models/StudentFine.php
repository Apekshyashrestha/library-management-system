<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentFine extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'issue_id',
        'amount',
        'description',
        'paid_at',
        'paid_date',
    ];

    protected $casts = [
        'paid_date' => 'date',
    ];

    /**
     * Fine belongs to a student
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Fine belongs to an issue
     */
    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }

    /**
     * Check if fine is paid
     */
    public function isPaid()
    {
        return !is_null($this->paid_at);
    }
}
