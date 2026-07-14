<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Services\CirculationRuleService;
use Carbon\Carbon;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'book_id',
        'issued_at',
        'due_date',
        'returned_at',
        'status',
        'fine',
        'fine_days_late',
        'fine_paid_at',
        'fine_cleared_by_admin_id',
        'fine_clear_remarks',
    ];

    protected $casts = [
        'fine_paid_at' => 'datetime',
    ];

    /**
     * Each issue belongs to a student
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Each issue belongs to a book item
     */
    public function book()
    {
        return $this->belongsTo(BooksItem::class);
    }

    public function fineClearedBy()
    {
        return $this->belongsTo(Admin::class, 'fine_cleared_by_admin_id');
    }

    /**
     * Calculate fine based on due date and category fine rule
     */
    public function calculateFine()
    {
        return app(CirculationRuleService::class)->calculateFine($this)['amount'];
    }
}
