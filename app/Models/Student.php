<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'quran_center_id',
        'teacher_id',
        'phone',
        'date_of_birth',
        'is_sponsored',
        'guardian_name',
        'guardian_phone',
        'certificate_file_path'
    ];
    
    protected $casts = [
        'date_of_birth' => 'date',
        'is_sponsored' => 'boolean'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function quranCenter()
    {
        return $this->belongsTo(QuranCenter::class);
    }
    
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
    
    public function monthlyProgress()
    {
        return $this->hasMany(MonthlyProgress::class);
    }
    
    public function quarterProgress()
    {
        return $this->hasMany(QuarterProgressDetail::class);
    }
}