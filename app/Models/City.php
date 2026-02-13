<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = ['country_id', 'name_ar', 'name_en'];
    
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
    
    public function quranCenters()
    {
        return $this->hasMany(QuranCenter::class);
    }
}