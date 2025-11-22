<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $with = ['clashroom'];

    public function clashroom() {
        return $this->belongsTo(Clashroom::class,'clashroom_id');
    }
}
