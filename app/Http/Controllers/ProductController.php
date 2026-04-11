<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Satuan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('satuan', 'supplier', 'images');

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
            'gambar' => 'nullable|array',
            'gambar.*' => 'image|mimes:jpeg,png,webp,gif|max:5120',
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

        // Handle multiple image uploads
        if ($request->hasFile('gambar')) {
            $files = $request->file('gambar');
            // Set first image as main thumbnail (backward compatibility)
            $firstPath = $files[0]->store('products', 'public');
            $data['gambar'] = '/storage/' . $firstPath;
        }

        $product = Product::create($data);

        // Store all images in product_images table
        if ($request->hasFile('gambar')) {
            $files = $request->file('gambar');
            foreach ($files as $index => $file) {
                if ($index === 0) {
                    // Already stored above
                    $path = $firstPath;
                } else {
                    $path = $file->store('products', 'public');
                }
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => '/storage/' . $path,
                    'sort_order' => $index,
                ]);
            }
        }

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
            'gambar_baru' => 'nullable|array',
            'gambar_baru.*' => 'image|mimes:jpeg,png,webp,gif|max:5120',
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

        // Handle removal of specific images
        if ($request->has('remove_images')) {
            $removeIds = $request->input('remove_images', []);
            foreach ($removeIds as $imageId) {
                $img = ProductImage::where('id', $imageId)
                    ->where('product_id', $product->id)
                    ->first();
                if ($img) {
                    $oldPath = str_replace('/storage/', '', $img->path);
                    Storage::disk('public')->delete($oldPath);
                    $img->delete();
                }
            }
        }

        // Handle legacy remove_gambar (remove all images)
        if ($request->input('remove_all_images') === '1') {
            foreach ($product->images as $img) {
                $oldPath = str_replace('/storage/', '', $img->path);
                Storage::disk('public')->delete($oldPath);
                $img->delete();
            }
            // Also remove legacy gambar
            if ($product->gambar) {
                $oldPath = str_replace('/storage/', '', $product->gambar);
                Storage::disk('public')->delete($oldPath);
            }
            $data['gambar'] = null;
        }

        // Handle new image uploads (append)
        if ($request->hasFile('gambar_baru')) {
            $files = $request->file('gambar_baru');
            $maxOrder = $product->images()->max('sort_order') ?? -1;

            foreach ($files as $file) {
                $maxOrder++;
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => '/storage/' . $path,
                    'sort_order' => $maxOrder,
                ]);
            }
        }

        // Refresh and update main gambar from first image
        $product->load('images');
        $firstImage = $product->images->first();
        if ($firstImage) {
            $data['gambar'] = $firstImage->path;
        } elseif (!isset($data['gambar'])) {
            // No images left, clear gambar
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

        // Delete all images from storage
        foreach ($product->images as $img) {
            $oldPath = str_replace('/storage/', '', $img->path);
            Storage::disk('public')->delete($oldPath);
        }

        // Delete legacy gambar
        if ($product->gambar) {
            $oldPath = str_replace('/storage/', '', $product->gambar);
            Storage::disk('public')->delete($oldPath);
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
