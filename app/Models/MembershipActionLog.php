<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipActionLog extends Model
{
    protected $fillable = [
        'user_id',
        'admin_id',
        'action',
        'old_feature_id',
        'new_feature_id',
        'old_expired_at',
        'new_expired_at',
        'note',
    ];

    protected $casts = [
        'old_expired_at' => 'datetime',
        'new_expired_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function oldFeature(): BelongsTo
    {
        return $this->belongsTo(Feature::class, 'old_feature_id');
    }

    public function newFeature(): BelongsTo
    {
        return $this->belongsTo(Feature::class, 'new_feature_id');
    }
}
