<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Issue;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'roll_no',
        'email',
        'contact_number',
        'address',
        'is_active',
        'password',
        'faculty_id',
        'category_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * A student can have many issued books
     */
    public function issues()
    {
        return $this->hasMany(Issue::class);
    }
    public function department()
{
    return $this->belongsTo(Department::class, 'faculty_id', 'id');
}
  
    public function parton(){
        return $this->hasOne(Category::class);
    }

    public function patronCategory()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function notifications()
{
    return $this->hasMany(Notification::class);
}
}
