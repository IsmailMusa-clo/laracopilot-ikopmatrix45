<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseSection extends Model
{
    protected $fillable = [
        'course_id',
        'title_ar',
        'title_en',
        'order',
        'description'
    ];
    
    protected $casts = [
        'order' => 'integer'
    ];
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    public function contents()
    {
        return $this->hasMany(CourseContent::class);
    }
}