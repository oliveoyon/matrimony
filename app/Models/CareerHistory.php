<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerHistory extends Model
{
    protected $fillable = [
        'user_id',
        'company',
        'designation',
        'starting_year',
        'ending_year'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
