<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'image',
        'mobile_image',
        'link',
        'position',
        'open_new_tab',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'open_new_tab' => 'boolean',
    ];

    public function getImageUrlAttribute(): string
    {
        return asset('public/storage/' . $this->image);
    }

    public function getMobileImageUrlAttribute(): string
    {
        return asset('public/storage/' . $this->mobile_image);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)
                 ->latest();
    }
}