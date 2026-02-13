<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuarterProgressDetail extends Model
{
    protected $fillable = [
        'student_id',
        'quarter',
        'year',
        'total_surahs_memorized',
        'total_verses_memorized',
        'average_grade',
        'calculated_at'
    ];
    
    protected $casts = [
        'average_grade' => 'decimal:2',
        'calculated_at' => 'datetime'
    ];
    
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}