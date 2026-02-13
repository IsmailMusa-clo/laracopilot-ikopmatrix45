<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'quran_center_id',
        'phone',
        'specialization',
        'certificate_file_path'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function quranCenter()
    {
        return $this->belongsTo(QuranCenter::class);
    }
    
    public function students()
    {
        return $this->hasMany(Student::class);
    }
    
    public function monthlyProgress()
    {
        return $this->hasMany(MonthlyProgress::class);
    }
}