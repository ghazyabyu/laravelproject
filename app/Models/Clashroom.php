<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clashroom extends Model
{
    /** @use HasFactory<\Database\Factories\ClashroomFactory> */
    use HasFactory;

    public function students(){
        return $this->hasMany(Student::class,'clashroom_id');
    }
}
