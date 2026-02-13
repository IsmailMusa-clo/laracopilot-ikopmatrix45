<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surah extends Model
{
    protected $fillable = [
        'number',
        'name_ar',
        'name_en',
        'name_transliteration',
        'total_verses',
        'revelation_place',
        'verses_json'
    ];
    
    protected $casts = [
        'verses_json' => 'array'
    ];
    
    public function monthlyProgressDetails()
    {
        return $this->hasMany(MonthlyProgressDetail::class);
    }
}