<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Satuan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('satuan', 'supplier');

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $products = $query->orderBy('nama_produk')->paginate(12);
        $satuans = Satuan::orderBy('nama_satuan')->get();

        return view('products.index', compact('products', 'satuans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,webp,gif|max:5120',
        ]);

        $data = $request->only([
            'sku', 'nama_produk', 'deskripsi',
            'harga_beli', 'harga_jual',
            'harga_beli_dus', 'harga_jual_dus',
            'harga_beli_pack', 'harga_jual_pack',
            'box_per_dus', 'pcs_per_box',
            'stok', 'stok_minimum',
            'satuan_id', 'supplier_id',
            'kategori', 'subkategori',
        ]);

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('products', 'public');
            $data['gambar'] = '/storage/' . $path;
        }

        Product::create($data);

        ActivityLog::create([
            'type' => 'product_create',
            'aktivitas' => 'Menambahkan produk: ' . $request->nama_produk,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,webp,gif|max:5120',
        ]);

        $data = $request->only([
            'sku', 'nama_produk', 'deskripsi',
            'harga_beli', 'harga_jual',
            'harga_beli_dus', 'harga_jual_dus',
            'harga_beli_pack', 'harga_jual_pack',
            'box_per_dus', 'pcs_per_box',
            'stok', 'stok_minimum',
            'satuan_id', 'supplier_id',
            'kategori', 'subkategori',
        ]);

        // Handle image upload
        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($product->gambar) {
                $oldPath = str_replace('/storage/', '', $product->gambar);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('gambar')->store('products', 'public');
            $data['gambar'] = '/storage/' . $path;
        } elseif ($request->input('remove_gambar') === '1') {
            // Remove existing image
            if ($product->gambar) {
                $oldPath = str_replace('/storage/', '', $product->gambar);
                Storage::disk('public')->delete($oldPath);
            }
            $data['gambar'] = null;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        // Check dependencies
        if ($product->bundleItems()->exists()) {
            return back()->with('error', 'Produk tidak bisa dihapus karena masih terdaftar dalam paket bundling.');
        }
        if ($product->stockIns()->exists()) {
            return back()->with('error', 'Produk tidak bisa dihapus karena memiliki riwayat stok masuk.');
        }
        if ($product->stockOuts()->exists()) {
            return back()->with('error', 'Produk tidak bisa dihapus karena memiliki riwayat transaksi barang keluar.');
        }

        // Delete image if exists
        if ($product->gambar && file_exists(public_path($product->gambar))) {
            unlink(public_path($product->gambar));
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,png,webp,gif|max:5120',
        ]);

        $path = $request->file('gambar')->store('products', 'public');

        return response()->json([
            'success' => true,
            'imageUrl' => '/storage/' . $path,
        ]);
    }

    public function lowStock()
    {
        $products = Product::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        return response()->json($products);
    }
}
