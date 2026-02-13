<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuranCenter extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'country_id',
        'city_id',
        'address',
        'phone',
        'email',
        'description'
    ];
    
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
    
    public function city()
    {
        return $this->belongsTo(City::class);
    }
    
    public function teachers()
    {
        return $this->hasMany(Teacher::class);
    }
    
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}