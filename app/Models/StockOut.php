<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOut extends Model
{
    protected $table = 'stock_out';

    protected $fillable = [
        'product_id', 'bundle_id', 'qty',
        'harga_jual_per_unit', 'total_harga',
        'unit', 'tanggal', 'catatan', 'created_by',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function bundle(): BelongsTo
    {
        return $this->belongsTo(Bundle::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
