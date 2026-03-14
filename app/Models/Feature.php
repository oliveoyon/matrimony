<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $fillable = [
        'name',
        'price',
        'duration_days',
        'interest_limit',
        'message_limit',
        'gallery_limit',
        'contact_view',
        'priority_listing'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
