@extends('layouts.app')
@section('title', 'Produk')
@section('subtitle', 'Kelola master data produk Anda')

@push('styles')
<style>
    .product-card {
        border-radius: 1rem;
        border: 1px solid hsl(220 13% 91%);
        background: #ffffff;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
    }
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.15);
    }
    .product-card:hover .product-img {
        transform: scale(1.05);
    }
    .product-card:hover .product-name {
        color: hsl(252 87% 68%);
    }
    .product-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .product-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .aspect-square {
        aspect-ratio: 1 / 1;
        position: relative;
        overflow: hidden;
    }
    .stock-badge {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        z-index: 10;
    }
    .stock-badge .badge {
        font-size: 0.625rem;
        padding: 0.125rem 0.375rem;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Product colors */
    .product-bg-1 { background: linear-gradient(135deg, hsl(220 70% 95%), hsl(240 70% 90%)); }
    .product-bg-2 { background: linear-gradient(135deg, hsl(270 70% 95%), hsl(280 70% 90%)); }
    .product-bg-3 { background: linear-gradient(135deg, hsl(155 70% 92%), hsl(170 70% 87%)); }
    .product-bg-4 { background: linear-gradient(135deg, hsl(30 80% 95%), hsl(40 80% 90%)); }
    .product-bg-5 { background: linear-gradient(135deg, hsl(350 70% 95%), hsl(340 70% 90%)); }
    .product-bg-6 { background: linear-gradient(135deg, hsl(190 70% 93%), hsl(200 70% 88%)); }



    .product-icon-1 { color: hsl(220 80% 60%); }
    .product-icon-2 { color: hsl(270 80% 60%); }
    .product-icon-3 { color: hsl(155 80% 45%); }
    .product-icon-4 { color: hsl(30 80% 55%); }
    .product-icon-5 { color: hsl(350 80% 60%); }
    .product-icon-6 { color: hsl(190 80% 50%); }

    /* Detail Modal */
    .detail-modal .modal-content {
        max-width: 48rem;
        padding: 0;
        overflow: hidden;
    }
    .detail-left {
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .detail-info-box {
        border-radius: 0.75rem;
        background: hsl(220 14% 96%);
        padding: 0.75rem;
    }
    .detail-info-box.highlight {
        background: hsl(252 87% 68% / 0.05);
        border: 1px solid hsl(252 87% 68% / 0.1);
    }

    /* Image upload area */
    .image-upload-area {
        border: 2px dashed hsl(220 13% 85%);
        border-radius: 0.75rem;
        padding: 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
        overflow: hidden;
    }
    .image-upload-area:hover {
        border-color: hsl(252 87% 68%);
        background: hsl(252 87% 68% / 0.05);
    }
    .image-upload-area img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 0.5rem;
    }
    .image-remove-btn {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background: hsl(0 62.8% 50.6%);
        color: white;
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
    }
</style>
@endpush

@section('content')
<div class="space-y-4">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
        <div class="relative flex-1 max-w-xs">
            <form method="GET" class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" style="pointer-events:none;"></i>
                <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}" class="form-input pl-9" style="border-radius:0.75rem;" onchange="this.form.submit()">
            </form>
        </div>
        <button onclick="showModal('addProductModal')" class="btn-primary flex items-center gap-2" style="border-radius:0.75rem;">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah Produk
        </button>
    </div>

    {{-- Product Grid --}}
    @if($products->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 gap-3" style="color: hsl(220 9% 46%);">
            <i data-lucide="package" class="h-12 w-12" style="opacity:0.3;"></i>
            <p class="text-sm">Tidak ada produk ditemukan</p>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
            @foreach($products as $product)
                @php
                    $colorIndex = ($product->id % 6) + 1;
                    $stockStatus = 'Tersedia';
                    $stockVariant = 'badge-success';
                    if ($product->stok === 0) {
                        $stockStatus = 'Habis';
                        $stockVariant = 'badge-destructive';
                    } elseif ($product->stok <= $product->stok_minimum) {
                        $stockStatus = 'Menipis';
                        $stockVariant = 'badge-warning';
                    }
                @endphp
                <button type="button" class="product-card" onclick="showProductDetail({{ $product->toJson() }})">
                    {{-- Product Image Area --}}
                    <div class="aspect-square {{ $product->gambar ? '' : 'product-bg-' . $colorIndex }}">
                        @if($product->gambar)
                            <img src="{{ Str::startsWith($product->gambar, 'http') ? $product->gambar : (Str::startsWith($product->gambar, '/storage/') ? $product->gambar : asset('storage/' . $product->gambar)) }}" alt="{{ $product->nama_produk }}" class="product-img">
                        @else
                            <div class="product-placeholder">
                                <i data-lucide="package" class="h-14 w-14 product-icon-{{ $colorIndex }}" style="opacity:0.7;"></i>
                            </div>
                        @endif
                        {{-- Stock status badge --}}
                        <div class="stock-badge">
                            <span class="badge {{ $stockVariant }}">{{ $stockStatus }}</span>
                        </div>
                    </div>
                    {{-- Product Name --}}
                    <div class="p-3">
                        <p class="text-sm font-medium leading-tight line-clamp-2 product-name" style="transition: color 0.2s;">
                            {{ $product->nama_produk }}
                        </p>
                        @if($product->kategori)
                            <p class="text-xs mt-1 truncate" style="font-size:0.6875rem; color: hsl(220 9% 46%);">{{ $product->kategori }}</p>
                        @endif
                    </div>
                </button>
            @endforeach
        </div>
    @endif

    {{-- Pagination --}}
    <div class="flex justify-end gap-2 pt-2">
        {{ $products->links() }}
    </div>
</div>

{{-- ====== Product Detail Modal ====== --}}
<div id="productDetailModal" class="modal-overlay detail-modal">
    <div class="modal-content" style="max-width:48rem; padding:0; border-radius:1rem;">
        <div class="flex flex-col md:flex-row" style="min-height:400px;">
            {{-- Left: Image --}}
            <div id="detailLeft" class="detail-left md:w-2/5">
                <div id="detailImageContainer" class="w-full h-full flex items-center justify-center p-10">
                    <i data-lucide="package" id="detailPlaceholderIcon" class="h-24 w-24" style="opacity:0.8;"></i>
                </div>
                <img id="detailImage" src="" alt="" class="w-full h-full object-cover" style="min-height:300px; display:none;">
                {{-- Status badge --}}
                <div style="position:absolute; top:1rem; left:1rem;">
                    <span id="detailStatusBadge" class="badge"></span>
                </div>
                {{-- Action menu --}}
                <div style="position:absolute; bottom:1rem; right:1rem; display:flex; gap:0.5rem;">
                    <button onclick="editProductFromDetail()" class="p-2 rounded-xl" style="background:rgba(0,0,0,0.3); backdrop-filter:blur(4px); border:none; cursor:pointer; color:white;" title="Edit">
                        <i data-lucide="pencil" class="h-4 w-4"></i>
                    </button>
                    <button onclick="deleteProductFromDetail()" class="p-2 rounded-xl" style="background:rgba(0,0,0,0.3); backdrop-filter:blur(4px); border:none; cursor:pointer; color:hsl(0 62.8% 80%);" title="Hapus">
                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>

            {{-- Right: Detail --}}
            <div class="md:w-3/5 p-6 flex flex-col gap-4 overflow-y-auto" style="max-height:80vh;">
                {{-- Close button --}}
                <div class="flex justify-end" style="margin:-0.5rem -0.5rem 0 0;">
                    <button onclick="hideModal('productDetailModal')" class="p-1 rounded hover:bg-secondary" style="border:none;cursor:pointer;background:none;color:hsl(220 9% 46%);">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>

                <div>
                    <h2 id="detailName" class="text-xl font-bold leading-tight"></h2>
                    <div id="detailKategoriWrap" class="flex flex-wrap gap-2 mt-2">
                        <span id="detailKategori" class="badge badge-primary" style="display:none; font-size:0.75rem; gap:0.25rem;">
                            <i data-lucide="tag" class="h-3 w-3" style="display:inline;"></i>
                            <span id="detailKategoriText"></span>
                        </span>
                        <span id="detailSubkategori" class="badge" style="display:none; font-size:0.75rem; gap:0.25rem; border:1px solid hsl(220 13% 91%); background:transparent;">
                            <i data-lucide="layers" class="h-3 w-3" style="display:inline;"></i>
                            <span id="detailSubkategoriText"></span>
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    {{-- Harga Jual --}}
                    <div class="col-span-2 detail-info-box highlight">
                        <p class="text-xs flex items-center gap-1" style="color:hsl(220 9% 46%); margin-bottom:0.25rem;">
                            <i data-lucide="shopping-bag" class="h-3 w-3"></i> Harga Jual
                        </p>
                        <p class="text-lg font-bold" style="color:hsl(252 87% 68%);">
                            <span id="detailHargaJual"></span>
                            <span class="text-xs font-normal ml-1" style="color:hsl(220 9% 46%);">/ Pcs</span>
                        </p>
                        <p id="detailHargaJualPack" class="text-xs mt-0.5" style="color:hsl(220 9% 46%); display:none;"></p>
                        <p id="detailHargaJualDus" class="text-xs" style="color:hsl(220 9% 46%); display:none;"></p>
                    </div>

                    {{-- Stok --}}
                    <div class="detail-info-box">
                        <p class="text-xs flex items-center gap-1" style="color:hsl(220 9% 46%); margin-bottom:0.25rem;">
                            <i data-lucide="bar-chart-2" class="h-3 w-3"></i> Stok
                        </p>
                        <p id="detailStok" class="text-sm font-semibold"></p>
                        <p id="detailStokMin" class="mt-0.5" style="font-size:0.625rem; color:hsl(220 9% 46%);"></p>
                    </div>

                    {{-- Satuan --}}
                    <div class="detail-info-box">
                        <p class="text-xs" style="color:hsl(220 9% 46%); margin-bottom:0.25rem;">Satuan</p>
                        <p id="detailSatuan" class="text-sm font-semibold"></p>
                        <p id="detailKonversi" class="mt-0.5" style="font-size:0.625rem; color:hsl(220 9% 46%); display:none;"></p>
                    </div>

                    {{-- Supplier --}}
                    <div id="detailSupplierWrap" class="col-span-2 detail-info-box" style="display:none;">
                        <p class="text-xs flex items-center gap-1" style="color:hsl(220 9% 46%); margin-bottom:0.25rem;">
                            <i data-lucide="truck" class="h-3 w-3"></i> Supplier
                        </p>
                        <p id="detailSupplier" class="text-sm font-semibold"></p>
                    </div>

                    {{-- Harga Beli --}}
                    <div class="col-span-2 detail-info-box">
                        <p class="text-xs" style="color:hsl(220 9% 46%); margin-bottom:0.25rem;">Harga Beli</p>
                        <p class="text-sm font-semibold">
                            <span id="detailHargaBeli"></span>
                            <span class="text-xs font-normal ml-1" style="color:hsl(220 9% 46%);">/ Pcs</span>
                        </p>
                        <p id="detailHargaBeliPack" class="text-xs mt-0.5" style="color:hsl(220 9% 46%); display:none;"></p>
                        <p id="detailHargaBeliDus" class="text-xs" style="color:hsl(220 9% 46%); display:none;"></p>
                    </div>
                </div>

                {{-- Last Update --}}
                <div id="detailUpdatedWrap" class="flex items-center gap-1.5 text-xs pt-1" style="border-top:1px solid hsl(220 13% 91%); color:hsl(220 9% 46%); display:none;">
                    <i data-lucide="clock" class="h-3 w-3"></i>
                    <span id="detailUpdatedAt"></span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ====== Delete Confirmation Modal ====== --}}
<div id="deleteProductModal" class="modal-overlay">
    <div class="modal-content" style="max-width:24rem; text-align:center;">
        <div class="flex flex-col items-center gap-3 py-4">
            <div style="width:3rem; height:3rem; border-radius:50%; background:hsl(0 62.8% 50.6% / 0.15); display:flex; align-items:center; justify-content:center;">
                <i data-lucide="alert-triangle" class="h-6 w-6" style="color:hsl(0 62.8% 50.6%);"></i>
            </div>
            <h3 class="text-lg font-semibold">Hapus Produk?</h3>
            <p class="text-sm" style="color:hsl(220 9% 46%);">Produk <strong id="deleteProductName"></strong> akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.</p>
        </div>
        <form id="deleteProductForm" method="POST">
            @csrf @method('DELETE')
            <div class="flex justify-center gap-2 pt-2">
                <button type="button" onclick="hideModal('deleteProductModal')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>

{{-- Add Product Modal --}}
<div id="addProductModal" class="modal-overlay">
    <div class="modal-content max-w-lg">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Tambah Produk</h3>
            <button onclick="hideModal('addProductModal')" class="p-1 rounded hover:bg-secondary" style="border:none;cursor:pointer;background:none;color:hsl(220 9% 46%);"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            {{-- Image upload --}}
            <div>
                <label class="form-label">Gambar Produk</label>
                <div class="image-upload-area" onclick="document.getElementById('add_gambar_input').click()">
                    <div id="add_image_placeholder">
                        <i data-lucide="image-plus" class="h-8 w-8 mx-auto mb-2" style="color:hsl(220 9% 46%);"></i>
                        <p class="text-xs" style="color:hsl(220 9% 46%);">Klik untuk upload gambar</p>
                    </div>
                    <img id="add_image_preview" src="" alt="" style="display:none;">
                    <button type="button" id="add_image_remove" class="image-remove-btn" onclick="event.stopPropagation(); removeAddImage()" style="display:none;">×</button>
                </div>
                <input type="file" id="add_gambar_input" name="gambar" accept="image/*" style="display:none;" onchange="previewAddImage(this)">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nama Produk *</label>
                    <input type="text" name="nama_produk" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-input" rows="2"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Harga Beli *</label>
                    <input type="number" name="harga_beli" class="form-input" required min="0">
                </div>
                <div>
                    <label class="form-label">Harga Jual *</label>
                    <input type="number" name="harga_jual" class="form-input" required min="0">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Stok Awal</label>
                    <input type="number" name="stok" class="form-input" value="0" min="0">
                </div>
                <div>
                    <label class="form-label">Stok Minimum</label>
                    <input type="number" name="stok_minimum" class="form-input" value="0" min="0">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-input">
                </div>
                <div>
                    <label class="form-label">Sub Kategori</label>
                    <input type="text" name="subkategori" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Satuan</label>
                <select name="satuan_id" class="form-input">
                    <option value="">-- Pilih Satuan --</option>
                    @foreach($satuans as $s)
                    <option value="{{ $s->id }}">{{ $s->nama_satuan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="hideModal('addProductModal')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Product Modal --}}
<div id="editProductModal" class="modal-overlay">
    <div class="modal-content max-w-lg">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Edit Produk</h3>
            <button onclick="hideModal('editProductModal')" class="p-1 rounded hover:bg-secondary" style="border:none;cursor:pointer;background:none;color:hsl(220 9% 46%);"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>
        <form id="editProductForm" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            {{-- Image upload --}}
            <div>
                <label class="form-label">Gambar Produk</label>
                <div class="image-upload-area" onclick="document.getElementById('edit_gambar_input').click()">
                    <div id="edit_image_placeholder">
                        <i data-lucide="image-plus" class="h-8 w-8 mx-auto mb-2" style="color:hsl(220 9% 46%);"></i>
                        <p class="text-xs" style="color:hsl(220 9% 46%);">Klik untuk upload gambar</p>
                    </div>
                    <img id="edit_image_preview" src="" alt="" style="display:none;">
                    <button type="button" id="edit_image_remove" class="image-remove-btn" onclick="event.stopPropagation(); removeEditImage()" style="display:none;">×</button>
                </div>
                <input type="file" id="edit_gambar_input" name="gambar" accept="image/*" style="display:none;" onchange="previewEditImage(this)">
                <input type="hidden" id="edit_remove_gambar" name="remove_gambar" value="0">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nama Produk *</label>
                    <input type="text" name="nama_produk" id="edit_nama_produk" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" id="edit_sku" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="edit_deskripsi" class="form-input" rows="2"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Harga Beli *</label>
                    <input type="number" name="harga_beli" id="edit_harga_beli" class="form-input" required min="0">
                </div>
                <div>
                    <label class="form-label">Harga Jual *</label>
                    <input type="number" name="harga_jual" id="edit_harga_jual" class="form-input" required min="0">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" id="edit_stok" class="form-input" min="0">
                </div>
                <div>
                    <label class="form-label">Stok Minimum</label>
                    <input type="number" name="stok_minimum" id="edit_stok_minimum" class="form-input" min="0">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" id="edit_kategori" class="form-input">
                </div>
                <div>
                    <label class="form-label">Sub Kategori</label>
                    <input type="text" name="subkategori" id="edit_subkategori" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Satuan</label>
                <select name="satuan_id" id="edit_satuan_id" class="form-input">
                    <option value="">-- Pilih Satuan --</option>
                    @foreach($satuans as $s)
                    <option value="{{ $s->id }}">{{ $s->nama_satuan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="hideModal('editProductModal')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let currentDetailProduct = null;

function formatRupiah(n) {
    return 'Rp ' + Number(n).toLocaleString('id-ID');
}

function formatStock(totalPcs, boxPerDus, pcsPerBox) {
    if (!boxPerDus || !pcsPerBox) return totalPcs + ' Pcs';
    const pcsInDus = boxPerDus * pcsPerBox;
    const dus = Math.floor(totalPcs / pcsInDus);
    const remainingAfterDus = totalPcs % pcsInDus;
    const pack = Math.floor(remainingAfterDus / pcsPerBox);
    const pcs = remainingAfterDus % pcsPerBox;
    const parts = [];
    if (dus > 0) parts.push(dus + ' Dus');
    if (pack > 0) parts.push(pack + ' Pack');
    if (pcs > 0 || parts.length === 0) parts.push(pcs + ' Pcs');
    return parts.join(', ');
}

function getImageUrl(gambar) {
    if (!gambar) return '';
    if (gambar.startsWith('http')) return gambar;
    if (gambar.startsWith('/storage/')) return gambar;
    return '/storage/' + gambar;
}

function showProductDetail(product) {
    currentDetailProduct = product;
    const colorIndex = (product.id % 6) + 1;

    // Image
    const detailLeft = document.getElementById('detailLeft');
    const detailImage = document.getElementById('detailImage');
    const detailPlaceholder = document.getElementById('detailImageContainer');

    // Reset classes
    detailLeft.className = 'detail-left md:w-2/5';

    if (product.gambar) {
        detailImage.src = getImageUrl(product.gambar);
        detailImage.style.display = 'block';
        detailPlaceholder.style.display = 'none';
    } else {
        detailImage.style.display = 'none';
        detailPlaceholder.style.display = 'flex';
        detailLeft.classList.add('product-bg-' + colorIndex);
        document.getElementById('detailPlaceholderIcon').className = 'h-24 w-24 product-icon-' + colorIndex;
    }

    // Status
    let statusText = 'Tersedia', statusClass = 'badge-success';
    if (product.stok === 0) { statusText = 'Habis'; statusClass = 'badge-destructive'; }
    else if (product.stok <= product.stok_minimum) { statusText = 'Menipis'; statusClass = 'badge-warning'; }
    const badge = document.getElementById('detailStatusBadge');
    badge.className = 'badge ' + statusClass;
    badge.textContent = statusText;

    // Name
    document.getElementById('detailName').textContent = product.nama_produk;

    // Kategori
    if (product.kategori) {
        document.getElementById('detailKategori').style.display = 'inline-flex';
        document.getElementById('detailKategoriText').textContent = product.kategori;
    } else {
        document.getElementById('detailKategori').style.display = 'none';
    }
    if (product.subkategori) {
        document.getElementById('detailSubkategori').style.display = 'inline-flex';
        document.getElementById('detailSubkategoriText').textContent = product.subkategori;
    } else {
        document.getElementById('detailSubkategori').style.display = 'none';
    }

    // Harga Jual
    document.getElementById('detailHargaJual').textContent = formatRupiah(product.harga_jual);
    const hjPack = document.getElementById('detailHargaJualPack');
    if (product.harga_jual_pack) { hjPack.textContent = 'Pack: ' + formatRupiah(product.harga_jual_pack); hjPack.style.display = 'block'; }
    else { hjPack.style.display = 'none'; }
    const hjDus = document.getElementById('detailHargaJualDus');
    if (product.harga_jual_dus) { hjDus.textContent = 'Dus: ' + formatRupiah(product.harga_jual_dus); hjDus.style.display = 'block'; }
    else { hjDus.style.display = 'none'; }

    // Stok
    document.getElementById('detailStok').textContent = formatStock(product.stok, product.box_per_dus, product.pcs_per_box);
    document.getElementById('detailStokMin').textContent = 'Min: ' + product.stok_minimum + ' Pcs';

    // Satuan
    const satuanName = product.satuan ? product.satuan.nama_satuan : '-';
    document.getElementById('detailSatuan').textContent = satuanName;
    const konversi = document.getElementById('detailKonversi');
    if (product.box_per_dus && product.pcs_per_box) {
        konversi.textContent = '1 Dus = ' + (product.box_per_dus * product.pcs_per_box) + ' Pcs';
        konversi.style.display = 'block';
    } else { konversi.style.display = 'none'; }

    // Supplier
    const supplierWrap = document.getElementById('detailSupplierWrap');
    if (product.supplier && product.supplier.nama_supplier) {
        document.getElementById('detailSupplier').textContent = product.supplier.nama_supplier;
        supplierWrap.style.display = 'block';
    } else { supplierWrap.style.display = 'none'; }

    // Harga Beli
    document.getElementById('detailHargaBeli').textContent = formatRupiah(product.harga_beli);
    const hbPack = document.getElementById('detailHargaBeliPack');
    if (product.harga_beli_pack) { hbPack.textContent = 'Pack: ' + formatRupiah(product.harga_beli_pack); hbPack.style.display = 'block'; }
    else { hbPack.style.display = 'none'; }
    const hbDus = document.getElementById('detailHargaBeliDus');
    if (product.harga_beli_dus) { hbDus.textContent = 'Dus: ' + formatRupiah(product.harga_beli_dus); hbDus.style.display = 'block'; }
    else { hbDus.style.display = 'none'; }

    // Updated at
    const updatedWrap = document.getElementById('detailUpdatedWrap');
    if (product.updated_at) {
        const d = new Date(product.updated_at);
        document.getElementById('detailUpdatedAt').textContent = 'Diperbarui ' + d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        updatedWrap.style.display = 'flex';
    } else { updatedWrap.style.display = 'none'; }

    showModal('productDetailModal');
    lucide.createIcons();
}

function editProductFromDetail() {
    if (!currentDetailProduct) return;
    hideModal('productDetailModal');
    editProduct(currentDetailProduct);
}

function deleteProductFromDetail() {
    if (!currentDetailProduct) return;
    hideModal('productDetailModal');
    document.getElementById('deleteProductName').textContent = currentDetailProduct.nama_produk;
    document.getElementById('deleteProductForm').action = '/products/' + currentDetailProduct.id;
    showModal('deleteProductModal');
}

function editProduct(product) {
    document.getElementById('editProductForm').action = '/products/' + product.id;
    document.getElementById('edit_nama_produk').value = product.nama_produk || '';
    document.getElementById('edit_sku').value = product.sku || '';
    document.getElementById('edit_deskripsi').value = product.deskripsi || '';
    document.getElementById('edit_harga_beli').value = product.harga_beli || 0;
    document.getElementById('edit_harga_jual').value = product.harga_jual || 0;
    document.getElementById('edit_stok').value = product.stok || 0;
    document.getElementById('edit_stok_minimum').value = product.stok_minimum || 0;
    document.getElementById('edit_kategori').value = product.kategori || '';
    document.getElementById('edit_subkategori').value = product.subkategori || '';
    document.getElementById('edit_satuan_id').value = product.satuan_id || '';
    document.getElementById('edit_remove_gambar').value = '0';

    // Show existing image if any
    const preview = document.getElementById('edit_image_preview');
    const placeholder = document.getElementById('edit_image_placeholder');
    const removeBtn = document.getElementById('edit_image_remove');
    if (product.gambar) {
        preview.src = getImageUrl(product.gambar);
        preview.style.display = 'block';
        placeholder.style.display = 'none';
        removeBtn.style.display = 'flex';
    } else {
        preview.style.display = 'none';
        placeholder.style.display = 'block';
        removeBtn.style.display = 'none';
    }

    showModal('editProductModal');
    lucide.createIcons();
}

// Image preview functions
function previewAddImage(input) {
    const file = input.files[0];
    if (!file) return;
    const preview = document.getElementById('add_image_preview');
    const placeholder = document.getElementById('add_image_placeholder');
    const removeBtn = document.getElementById('add_image_remove');
    const reader = new FileReader();
    reader.onloadend = function() {
        preview.src = reader.result;
        preview.style.display = 'block';
        placeholder.style.display = 'none';
        removeBtn.style.display = 'flex';
    };
    reader.readAsDataURL(file);
}

function removeAddImage() {
    const input = document.getElementById('add_gambar_input');
    const preview = document.getElementById('add_image_preview');
    const placeholder = document.getElementById('add_image_placeholder');
    const removeBtn = document.getElementById('add_image_remove');
    input.value = '';
    preview.style.display = 'none';
    placeholder.style.display = 'block';
    removeBtn.style.display = 'none';
}

function previewEditImage(input) {
    const file = input.files[0];
    if (!file) return;
    const preview = document.getElementById('edit_image_preview');
    const placeholder = document.getElementById('edit_image_placeholder');
    const removeBtn = document.getElementById('edit_image_remove');
    document.getElementById('edit_remove_gambar').value = '0';
    const reader = new FileReader();
    reader.onloadend = function() {
        preview.src = reader.result;
        preview.style.display = 'block';
        placeholder.style.display = 'none';
        removeBtn.style.display = 'flex';
    };
    reader.readAsDataURL(file);
}

function removeEditImage() {
    const input = document.getElementById('edit_gambar_input');
    const preview = document.getElementById('edit_image_preview');
    const placeholder = document.getElementById('edit_image_placeholder');
    const removeBtn = document.getElementById('edit_image_remove');
    input.value = '';
    preview.style.display = 'none';
    placeholder.style.display = 'block';
    removeBtn.style.display = 'none';
    document.getElementById('edit_remove_gambar').value = '1';
}
</script>
@endpush
@endsection
