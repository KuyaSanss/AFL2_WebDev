<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    /** @use HasFactory<\Database\Factories\BarangFactory> */
    use HasFactory;

    protected $fillable = [
        "number",
        "code",
        "name",
        "satuan",
        "stok",
        "hargaJual",
        "category_id",
        "image",
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
