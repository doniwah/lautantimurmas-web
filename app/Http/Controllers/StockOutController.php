<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Product;
use App\Models\Bundle;
use App\Models\BundleItem;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class StockOutController extends Controller
{
    public function index()
    {
        $stockOuts = StockOut::with('product', 'bundle', 'creator')
            ->orderBy('tanggal', 'desc')
            ->paginate(20);

        $products = Product::where('stok', '>', 0)->orderBy('nama_produk')->get();
        $bundles = Bundle::with('items.product')->orderBy('name')->get();

        return view('stock-out.index', compact('stockOuts', 'products', 'bundles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:product,bundle',
            'qty' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        if ($request->type === 'product') {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'harga_jual_per_unit' => 'required|numeric|min:0',
            ]);

            $product = Product::findOrFail($request->product_id);

            if ($product->stok < $request->qty) {
                return back()->with('error', 'Stok tidak cukup. Sisa stok: ' . $product->stok);
            }

            $totalHarga = $request->qty * $request->harga_jual_per_unit;

            StockOut::create([
                'product_id' => $request->product_id,
                'qty' => $request->qty,
                'harga_jual_per_unit' => $request->harga_jual_per_unit,
                'total_harga' => $totalHarga,
                'unit' => $request->unit ?? 'pcs',
                'tanggal' => $request->tanggal,
                'catatan' => $request->catatan,
                'created_by' => auth()->id(),
            ]);

            $product->decrement('stok', $request->qty);

            ActivityLog::create([
                'type' => 'stock_out',
                'aktivitas' => "Stok keluar: {$product->nama_produk} ({$request->qty} pcs)",
                'user_id' => auth()->id(),
            ]);
        } else {
            // Bundle
            $request->validate([
                'bundle_id' => 'required|exists:bundles,id',
            ]);

            $bundle = Bundle::with('items.product')->findOrFail($request->bundle_id);

            // Check stock availability for all bundle items
            foreach ($bundle->items as $item) {
                $needed = $item->qty * $request->qty;
                if ($item->product->stok < $needed) {
                    return back()->with('error', "Stok {$item->product->nama_produk} tidak cukup. Dibutuhkan: {$needed}, Tersedia: {$item->product->stok}");
                }
            }

            $totalHarga = $request->qty * $bundle->harga_jual;

            StockOut::create([
                'bundle_id' => $request->bundle_id,
                'qty' => $request->qty,
                'total_harga' => $totalHarga,
                'tanggal' => $request->tanggal,
                'catatan' => $request->catatan,
                'created_by' => auth()->id(),
            ]);

            // Decrease stock for each product in bundle
            foreach ($bundle->items as $item) {
                $item->product->decrement('stok', $item->qty * $request->qty);
            }

            ActivityLog::create([
                'type' => 'stock_out',
                'aktivitas' => "Stok keluar (bundle): {$bundle->name} ({$request->qty} pcs)",
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('stock-out.index')->with('success', 'Stok keluar berhasil dicatat.');
    }
}
