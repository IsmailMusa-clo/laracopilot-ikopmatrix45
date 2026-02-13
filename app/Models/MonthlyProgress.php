<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyProgress extends Model
{
    protected $fillable = [
        'student_id',
        'teacher_id',
        'month',
        'year',
        'grade',
        'notes',
        'submitted_at'
    ];
    
    protected $casts = [
        'submitted_at' => 'datetime'
    ];
    
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
    
    public function details()
    {
        return $this->hasMany(MonthlyProgressDetail::class);
    }
}