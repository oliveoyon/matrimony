<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MemberGalleryImage extends Model
{
    protected $fillable = [
        'user_id',
        'image_path',
        'caption',
        'status',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $appends = ['image_url'];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getImageUrlAttribute(): string
    {
        return Storage::url($this->image_path);
    }
}
