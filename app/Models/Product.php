<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'sku', 'nama_produk', 'deskripsi',
        'harga_beli', 'harga_jual',
        'harga_beli_dus', 'harga_jual_dus',
        'harga_beli_pack', 'harga_jual_pack',
        'box_per_dus', 'pcs_per_box',
        'stok', 'stok_minimum',
        'satuan_id', 'supplier_id',
        'kategori', 'subkategori', 'gambar',
    ];

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockIns(): HasMany
    {
        return $this->hasMany(StockIn::class);
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class);
    }

    public function bundleItems(): HasMany
    {
        return $this->hasMany(BundleItem::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * Get all image URLs including legacy 'gambar' column.
     */
    public function getAllImageUrlsAttribute(): array
    {
        $urls = [];

        // Add images from product_images table
        foreach ($this->images as $img) {
            $path = $img->path;
            if (str_starts_with($path, 'http')) {
                $urls[] = $path;
            } elseif (str_starts_with($path, '/storage/')) {
                $urls[] = $path;
            } else {
                $urls[] = '/storage/' . $path;
            }
        }

        // If no images in table but legacy gambar column exists, use that
        if (empty($urls) && $this->gambar) {
            $g = $this->gambar;
            if (str_starts_with($g, 'http')) {
                $urls[] = $g;
            } elseif (str_starts_with($g, '/storage/')) {
                $urls[] = $g;
            } else {
                $urls[] = '/storage/' . $g;
            }
        }

        return $urls;
    }

    public function isLowStock(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }
}
