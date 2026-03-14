<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationHistory extends Model
{
    protected $fillable = [
        'user_id',
        'institute',
        'degree',
        'field_of_study',
        'registration_no',
        'roll_no',
        'starting_year',
        'ending_year',
        'result',
        'out_of'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
