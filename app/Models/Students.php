<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Students extends Model
{

public function courses()
{
    
    return $this->belongsToMany(Courses::class, 'enrollments');
}
    
}
