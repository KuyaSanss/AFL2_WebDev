<?php

namespace App\Models;

use Database\Factories\BarangFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    /** @use HasFactory<BarangFactory> */
    use HasFactory;

    protected $fillable = [
        'number',
        'code',
        'name',
        'image',
        'satuan',
        'stok',
        'hargaJual',
        'category_id',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
