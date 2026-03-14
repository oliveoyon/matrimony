<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberProfile extends Model
{
    protected $fillable = [
        'user_id',
        'date_of_birth',
        'gender',
        'religion',
        'marital_status',
        'languages',
        'profession',
        'financial_condition',
        'smoking_habit',
        'drinking_habit',
        'about_me',
        'photo',
    ];

    protected $casts = [
        'languages' => 'array',
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
