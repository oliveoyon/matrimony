<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GeneralSetting extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'phone2',
        'email',
        'fb',
        'linkedin',
        'twitter',
        'youtube',
        'instagram',
        'whatsapp',
        'logo',
        'address',
    ];

    protected $appends = ['logo_url'];

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        return Storage::url($this->logo);
    }
}
