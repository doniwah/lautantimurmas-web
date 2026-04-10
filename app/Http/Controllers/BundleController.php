<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use App\Models\BundleItem;
use App\Models\Product;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class BundleController extends Controller
{
    public function index()
    {
        $bundles = Bundle::with('items.product')->orderBy('name')->get();
        $products = Product::orderBy('nama_produk')->get();

        return view('bundles.index', compact('bundles', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'kategori' => 'required|in:hampers,goodiebag',
            'harga_jual' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $bundle = Bundle::create($request->only('name', 'kategori', 'harga_jual'));

        foreach ($request->items as $item) {
            BundleItem::create([
                'bundle_id' => $bundle->id,
                'product_id' => $item['product_id'],
                'qty' => $item['qty'],
            ]);
        }

        ActivityLog::create([
            'type' => 'bundle_create',
            'aktivitas' => 'Menambahkan bundling: ' . $request->name,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('bundles.index')->with('success', 'Bundle berhasil ditambahkan.');
    }

    public function update(Request $request, Bundle $bundle)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'kategori' => 'required|in:hampers,goodiebag',
            'harga_jual' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $bundle->update($request->only('name', 'kategori', 'harga_jual'));

        // Replace items
        $bundle->items()->delete();
        foreach ($request->items as $item) {
            BundleItem::create([
                'bundle_id' => $bundle->id,
                'product_id' => $item['product_id'],
                'qty' => $item['qty'],
            ]);
        }

        return redirect()->route('bundles.index')->with('success', 'Bundle berhasil diperbarui.');
    }

    public function destroy(Bundle $bundle)
    {
        if ($bundle->stockOuts()->exists()) {
            return back()->with('error', 'Bundle tidak bisa dihapus karena memiliki riwayat transaksi.');
        }

        $bundle->items()->delete();
        $bundle->delete();

        return redirect()->route('bundles.index')->with('success', 'Bundle berhasil dihapus.');
    }
}
