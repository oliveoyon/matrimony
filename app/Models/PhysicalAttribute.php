<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhysicalAttribute extends Model
{
    protected $fillable = [
        'user_id',
        'complexion',
        'height',
        'weight',
        'blood_group',
        'eye_color',
        'hair_color',
        'disability'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
