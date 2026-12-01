<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    protected $fillable = [
        'number',
        'code',
        'name',
        'image',
        'satuan',
        'stok',
        'hargaJual',
        'categoryId',
    ];

    /**
     * Setiap barang milik satu category. Foreign key ditulis eksplisit karena memakai camelCase (categoryId).
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categoryId');
    }
}
