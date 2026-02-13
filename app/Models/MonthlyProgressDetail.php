<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyProgressDetail extends Model
{
    protected $fillable = [
        'monthly_progress_id',
        'surah_id',
        'from_verse',
        'to_verse',
        'memorization_quality',
        'recitation_quality',
        'tajweed_quality'
    ];
    
    protected $casts = [
        'memorization_quality' => 'integer',
        'recitation_quality' => 'integer',
        'tajweed_quality' => 'integer'
    ];
    
    public function monthlyProgress()
    {
        return $this->belongsTo(MonthlyProgress::class);
    }
    
    public function surah()
    {
        return $this->belongsTo(Surah::class);
    }
}