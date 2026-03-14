<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'country',
        'state',
        'city',
        'zip_code',
        'address'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
