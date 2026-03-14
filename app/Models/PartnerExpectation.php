<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerExpectation extends Model
{
    protected $fillable = [
        'user_id',
        'general_requirement',
        'country',
        'min_age',
        'max_age',
        'min_height',
        'max_height',
        'max_weight',
        'marital_status',
        'religion',
        'complexion',
        'smoking_habit',
        'drinking_habit',
        'min_degree',
        'profession',
        'languages',
        'personality',
        'financial_condition',
        'family_position'
    ];

    protected $casts = [
        'languages' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}