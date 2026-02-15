<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Courses extends Model
{
    
public function students()
{
    
    return $this->belongsToMany(Students::class, 'enrollments');
}
}
