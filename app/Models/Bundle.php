<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bundle extends Model
{
    protected $fillable = ['name', 'kategori', 'harga_jual'];

    public function items(): HasMany
    {
        return $this->hasMany(BundleItem::class);
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class);
    }

    public function getCostAttribute(): float
    {
        return $this->items->sum(function ($item) {
            return $item->qty * ($item->product->harga_beli ?? 0);
        });
    }
}
