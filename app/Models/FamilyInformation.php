<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilyInformation extends Model
{
    protected $table = 'family_information';

    protected $fillable = [
        'user_id',
        'father_name',
        'father_profession',
        'father_contact',
        'mother_name',
        'mother_profession',
        'mother_contact',
        'total_brother',
        'total_sister'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
