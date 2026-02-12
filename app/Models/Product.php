<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int,string>
     */
    protected $fillable = [
        'sku',
        'photo_path',
        'nama_product',
        'harga_jual',
        'harga_beli_pokok',
        'kategori_id',
        'stok',
        'stok_minimal',
        'is_active',
        'pelanggan_id',
    ];

    /**
     * Attribute casting.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'harga_jual' => 'integer',
        'harga_beli_pokok' => 'integer',
        'stok' => 'integer',
        'stok_minimal' => 'integer',
    ];

    /**
     * Product belongs to a Pelanggan (customer) optionally.
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    /**
     * Generate next SKU value.
     */
    public static function nomorSku(): string
    {
        $prefix = 'SKU-';
        $maxId = self::max('id') ?? 0;
        return $prefix . str_pad($maxId + 1, 5, '0', STR_PAD_LEFT);
    }
}
