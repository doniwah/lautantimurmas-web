<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with('product', 'supplier', 'creator')
            ->orderBy('tanggal', 'desc')
            ->paginate(20);

        $products = Product::orderBy('nama_produk')->get();
        $suppliers = Supplier::orderBy('nama')->get();

        return view('stock-in.index', compact('stockIns', 'products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ]);

        $totalHarga = $request->qty * $request->harga_beli;

        $stockIn = StockIn::create([
            'product_id' => $request->product_id,
            'supplier_id' => $request->supplier_id,
            'qty' => $request->qty,
            'harga_beli' => $request->harga_beli,
            'total_harga' => $totalHarga,
            'tanggal' => $request->tanggal,
            'catatan' => $request->catatan,
            'created_by' => auth()->id(),
        ]);

        // Update product stock
        $product = Product::find($request->product_id);
        $product->increment('stok', $request->qty);

        // Update product buy price if different
        if ($request->harga_beli != $product->harga_beli) {
            $product->update(['harga_beli' => $request->harga_beli]);
        }

        ActivityLog::create([
            'type' => 'stock_in',
            'aktivitas' => "Stok masuk: {$product->nama_produk} ({$request->qty} pcs)",
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('stock-in.index')->with('success', 'Stok masuk berhasil dicatat.');
    }
}
