<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title_ar',
        'title_en',
        'description',
        'level',
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean'
    ];
    
    public function sections()
    {
        return $this->hasMany(CourseSection::class);
    }
}