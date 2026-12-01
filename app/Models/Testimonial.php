<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'role',
        'content',
        'rating',
        'isActive',
        'sortOrder',
    ];

    protected $casts = [
        'rating' => 'integer',
        'isActive' => 'boolean',
        'sortOrder' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('isActive', true)
            ->orderBy('sortOrder')
            ->orderByDesc('id');
    }

    /**
     * Inisial untuk avatar, contoh: "Rev Violin" menjadi "RV".
     */
    public function initials(): string
    {
        $words = explode(' ', trim($this->name));
        $initials = strtoupper(substr($words[0], 0, 1));

        if (isset($words[1])) {
            $initials .= strtoupper(substr($words[1], 0, 1));
        }

        return $initials;
    }
}
