<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'question',
        'answer',
        'isActive',
        'sortOrder',
    ];

    protected $casts = [
        'isActive' => 'boolean',
        'sortOrder' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('isActive', true)
            ->orderBy('sortOrder')
            ->orderBy('id');
    }
}
