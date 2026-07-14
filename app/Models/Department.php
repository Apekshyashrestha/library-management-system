<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name'
    ];   
    
    public function student()
    {
        return $this->hasMany(Student::class, 'faculty_id', 'id');
    }

    public function books()
    {
        return $this->hasMany(Book::class, 'faculty_id');
    }
}
