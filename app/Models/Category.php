<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Satu category punya banyak barang. Foreign key ditulis eksplisit karena memakai camelCase (categoryId).
     */
    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class, 'categoryId');
    }
}
