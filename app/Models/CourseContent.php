<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseContent extends Model
{
    protected $fillable = [
        'course_section_id',
        'title_ar',
        'title_en',
        'content_type',
        'content_text',
        'content_file_path',
        'order'
    ];
    
    protected $casts = [
        'order' => 'integer'
    ];
    
    public function section()
    {
        return $this->belongsTo(CourseSection::class, 'course_section_id');
    }
}