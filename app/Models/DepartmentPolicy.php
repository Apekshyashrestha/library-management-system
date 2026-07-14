<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentPolicy extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'issue_days',
        'max_items',
        'description',
    ];

    /**
     * Each policy belongs to a department
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
