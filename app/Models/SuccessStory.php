<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SuccessStory extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'feature_image',
        'location',
        'married_at',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'married_at' => 'date',
    ];

    protected $appends = ['feature_image_url'];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function (Builder $builder): void {
                $builder->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function getFeatureImageUrlAttribute(): ?string
    {
        if (! $this->feature_image) {
            return null;
        }

        return Storage::url($this->feature_image);
    }
}

