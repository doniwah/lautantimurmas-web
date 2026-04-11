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
    .image-count-badge {
        position: absolute;
        bottom: 0.5rem;
        left: 0.5rem;
        z-index: 10;
        background: rgba(0,0,0,0.55);
        backdrop-filter: blur(4px);
        color: white;
        font-size: 0.625rem;
        padding: 0.125rem 0.5rem;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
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

    /* Image Carousel */
    .carousel-container {
        width: 100%;
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .carousel-track {
        display: flex;
        width: 100%;
        height: 100%;
        transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .carousel-slide {
        min-width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .carousel-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .carousel-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 15;
        background: rgba(0,0,0,0.35);
        backdrop-filter: blur(4px);
        border: none;
        color: white;
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
    }
    .carousel-btn:hover {
        background: rgba(0,0,0,0.6);
    }
    .carousel-btn.prev { left: 0.5rem; }
    .carousel-btn.next { right: 0.5rem; }
    .carousel-dots {
        position: absolute;
        bottom: 0.75rem;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 0.375rem;
        z-index: 15;
    }
    .carousel-dot {
        width: 0.5rem;
        height: 0.5rem;
        border-radius: 50%;
        background: rgba(255,255,255,0.45);
        border: none;
        cursor: pointer;
        padding: 0;
        transition: all 0.2s;
    }
    .carousel-dot.active {
        background: white;
        transform: scale(1.25);
    }

    /* Multi-image upload area */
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
    .upload-preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
        gap: 0.5rem;
        margin-top: 0.75rem;
    }
    .upload-preview-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 0.5rem;
        overflow: hidden;
        border: 1px solid hsl(220 13% 91%);
    }
    .upload-preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .upload-preview-item .main-badge {
        position: absolute;
        top: 0.125rem;
        left: 0.125rem;
        font-size: 0.5rem;
        background: hsl(252 87% 68%);
        color: white;
        padding: 0.0625rem 0.25rem;
        border-radius: 0.25rem;
    }
    .upload-preview-remove {
        position: absolute;
        top: 0.125rem;
        right: 0.125rem;
        background: hsl(0 62.8% 50.6%);
        color: white;
        border: none;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12px;
        line-height: 1;
    }
    .add-more-btn {
        aspect-ratio: 1;
        border: 2px dashed hsl(220 13% 85%);
        border-radius: 0.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        background: transparent;
        transition: all 0.2s;
        color: hsl(220 9% 46%);
        gap: 0.125rem;
    }
    .add-more-btn:hover {
        border-color: hsl(252 87% 68%);
        color: hsl(252 87% 68%);
        background: hsl(252 87% 68% / 0.05);
    }
    .existing-images-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
        gap: 0.5rem;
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
                    $allImages = $product->all_image_urls;
                    $firstImage = $allImages[0] ?? null;
                    $imageCount = count($allImages);
                @endphp
                <button type="button" class="product-card" onclick='showProductDetail(@json($product->toArray()), @json($allImages))'>
                    {{-- Product Image Area --}}
                    <div class="aspect-square {{ $firstImage ? '' : 'product-bg-' . $colorIndex }}">
                        @if($firstImage)
                            <img src="{{ $firstImage }}" alt="{{ $product->nama_produk }}" class="product-img">
                        @else
                            <div class="product-placeholder">
                                <i data-lucide="package" class="h-14 w-14 product-icon-{{ $colorIndex }}" style="opacity:0.7;"></i>
                            </div>
                        @endif
                        {{-- Stock status badge --}}
                        <div class="stock-badge">
                            <span class="badge {{ $stockVariant }}">{{ $stockStatus }}</span>
                        </div>
                        {{-- Image count badge --}}
                        @if($imageCount > 1)
                            <div class="image-count-badge">
                                <i data-lucide="images" class="h-3 w-3"></i>
                                {{ $imageCount }}
                            </div>
                        @endif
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
            {{-- Left: Image Carousel --}}
            <div id="detailLeft" class="detail-left md:w-2/5">
                {{-- Placeholder (no images) --}}
                <div id="detailImageContainer" class="w-full h-full flex items-center justify-center p-10">
                    <i data-lucide="package" id="detailPlaceholderIcon" class="h-24 w-24" style="opacity:0.8;"></i>
                </div>
                {{-- Carousel (has images) --}}
                <div id="detailCarousel" class="carousel-container" style="display:none;">
                    <div id="detailCarouselTrack" class="carousel-track"></div>
                    <button id="carouselPrev" class="carousel-btn prev" onclick="carouselNav(-1)">
                        <i data-lucide="chevron-left" class="h-4 w-4"></i>
                    </button>
                    <button id="carouselNext" class="carousel-btn next" onclick="carouselNav(1)">
                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </button>
                    <div id="carouselDots" class="carousel-dots"></div>
                </div>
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
            {{-- Multi-image upload --}}
            <div>
                <label class="form-label">Gambar Produk</label>
                <div id="addImageUploadArea" class="image-upload-area" onclick="document.getElementById('add_gambar_input').click()">
                    <div id="add_image_placeholder">
                        <i data-lucide="image-plus" class="h-8 w-8 mx-auto mb-2" style="color:hsl(220 9% 46%);"></i>
                        <p class="text-xs" style="color:hsl(220 9% 46%);">Klik untuk upload gambar (bisa pilih banyak)</p>
                    </div>
                </div>
                <input type="file" id="add_gambar_input" name="gambar[]" accept="image/*" multiple style="display:none;" onchange="handleAddImages(this)">
                <div id="add_preview_grid" class="upload-preview-grid" style="display:none;"></div>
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
            {{-- Existing images --}}
            <div>
                <label class="form-label">Gambar Produk</label>
                <div id="edit_existing_images" class="existing-images-grid" style="display:none;"></div>
                {{-- Add more images --}}
                <div id="editImageUploadArea" class="image-upload-area mt-2" onclick="document.getElementById('edit_gambar_input').click()">
                    <div>
                        <i data-lucide="image-plus" class="h-6 w-6 mx-auto mb-1" style="color:hsl(220 9% 46%);"></i>
                        <p class="text-xs" style="color:hsl(220 9% 46%);">Klik untuk tambah gambar baru</p>
                    </div>
                </div>
                <input type="file" id="edit_gambar_input" name="gambar_baru[]" accept="image/*" multiple style="display:none;" onchange="handleEditNewImages(this)">
                <div id="edit_new_preview_grid" class="upload-preview-grid" style="display:none;"></div>
                {{-- Hidden inputs for removed images will be appended here --}}
                <div id="edit_remove_inputs"></div>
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
let currentDetailImages = [];
let carouselIndex = 0;

// ─── Utility ─────────────────────────────────────────────────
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

function getImageUrl(path) {
    if (!path) return '';
    if (path.startsWith('http')) return path;
    if (path.startsWith('/storage/')) return path;
    return '/storage/' + path;
}

// ─── Carousel ────────────────────────────────────────────────
function initCarousel(images) {
    carouselIndex = 0;
    const track = document.getElementById('detailCarouselTrack');
    const dots = document.getElementById('carouselDots');
    track.innerHTML = '';
    dots.innerHTML = '';

    images.forEach((url, i) => {
        const slide = document.createElement('div');
        slide.className = 'carousel-slide';
        slide.innerHTML = '<img src="' + url + '" alt="Product Image ' + (i+1) + '">';
        track.appendChild(slide);

        const dot = document.createElement('button');
        dot.className = 'carousel-dot' + (i === 0 ? ' active' : '');
        dot.onclick = function() { goToSlide(i); };
        dots.appendChild(dot);
    });

    updateCarousel();
    // Show/hide nav buttons
    document.getElementById('carouselPrev').style.display = images.length > 1 ? 'flex' : 'none';
    document.getElementById('carouselNext').style.display = images.length > 1 ? 'flex' : 'none';
    document.getElementById('carouselDots').style.display = images.length > 1 ? 'flex' : 'none';
}

function carouselNav(dir) {
    const total = document.getElementById('detailCarouselTrack').children.length;
    carouselIndex = (carouselIndex + dir + total) % total;
    updateCarousel();
}

function goToSlide(i) {
    carouselIndex = i;
    updateCarousel();
}

function updateCarousel() {
    const track = document.getElementById('detailCarouselTrack');
    track.style.transform = 'translateX(-' + (carouselIndex * 100) + '%)';
    const dots = document.querySelectorAll('#carouselDots .carousel-dot');
    dots.forEach((d, i) => d.classList.toggle('active', i === carouselIndex));
}

// ─── Product Detail Modal ────────────────────────────────────
function showProductDetail(product, images) {
    currentDetailProduct = product;
    currentDetailImages = images || [];
    const colorIndex = (product.id % 6) + 1;

    // Image
    const detailLeft = document.getElementById('detailLeft');
    const detailCarousel = document.getElementById('detailCarousel');
    const detailPlaceholder = document.getElementById('detailImageContainer');

    // Reset classes
    detailLeft.className = 'detail-left md:w-2/5';

    if (currentDetailImages.length > 0) {
        detailCarousel.style.display = 'block';
        detailPlaceholder.style.display = 'none';
        initCarousel(currentDetailImages);
    } else {
        detailCarousel.style.display = 'none';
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

// ─── Edit Product ────────────────────────────────────────────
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

    // Show existing images
    const existingGrid = document.getElementById('edit_existing_images');
    const removeInputs = document.getElementById('edit_remove_inputs');
    existingGrid.innerHTML = '';
    removeInputs.innerHTML = '';

    const images = product.images || [];
    if (images.length > 0) {
        existingGrid.style.display = 'grid';
        images.forEach((img, idx) => {
            const item = document.createElement('div');
            item.className = 'upload-preview-item';
            item.id = 'existing-img-' + img.id;
            item.innerHTML =
                '<img src="' + getImageUrl(img.path) + '" alt="Image">' +
                (idx === 0 ? '<span class="main-badge">Utama</span>' : '') +
                '<button type="button" class="upload-preview-remove" onclick="removeExistingImage(' + img.id + ')">&times;</button>';
            existingGrid.appendChild(item);
        });
    } else {
        existingGrid.style.display = 'none';
    }

    // Clear new image previews
    document.getElementById('edit_new_preview_grid').innerHTML = '';
    document.getElementById('edit_new_preview_grid').style.display = 'none';
    document.getElementById('edit_gambar_input').value = '';
    editNewFiles = [];

    showModal('editProductModal');
    lucide.createIcons();
}

function removeExistingImage(imageId) {
    const el = document.getElementById('existing-img-' + imageId);
    if (el) el.remove();

    // Add hidden input to mark for removal
    const removeInputs = document.getElementById('edit_remove_inputs');
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'remove_images[]';
    input.value = imageId;
    removeInputs.appendChild(input);

    // Hide grid if empty
    const grid = document.getElementById('edit_existing_images');
    if (grid.children.length === 0) {
        grid.style.display = 'none';
    }
}

// ─── Add Product — Multi Image ───────────────────────────────
let addFiles = [];

function handleAddImages(input) {
    const newFiles = Array.from(input.files);
    addFiles = addFiles.concat(newFiles);
    renderAddPreviews();
    // Reset input so same file can be re-selected
    input.value = '';
}

function renderAddPreviews() {
    const grid = document.getElementById('add_preview_grid');
    const placeholder = document.getElementById('add_image_placeholder');

    if (addFiles.length === 0) {
        grid.style.display = 'none';
        placeholder.style.display = 'block';
        rebuildAddFileInput();
        return;
    }

    placeholder.style.display = 'none';
    grid.style.display = 'grid';
    grid.innerHTML = '';

    addFiles.forEach((file, idx) => {
        const item = document.createElement('div');
        item.className = 'upload-preview-item';

        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        item.appendChild(img);

        if (idx === 0) {
            const badge = document.createElement('span');
            badge.className = 'main-badge';
            badge.textContent = 'Utama';
            item.appendChild(badge);
        }

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'upload-preview-remove';
        removeBtn.innerHTML = '&times;';
        removeBtn.onclick = function() {
            addFiles.splice(idx, 1);
            renderAddPreviews();
        };
        item.appendChild(removeBtn);

        grid.appendChild(item);
    });

    // Add "add more" button
    const addMoreBtn = document.createElement('button');
    addMoreBtn.type = 'button';
    addMoreBtn.className = 'add-more-btn';
    addMoreBtn.innerHTML = '<i data-lucide="plus" class="h-5 w-5"></i><span style="font-size:0.5rem;">Tambah</span>';
    addMoreBtn.onclick = function() { document.getElementById('add_gambar_input').click(); };
    grid.appendChild(addMoreBtn);

    rebuildAddFileInput();
    lucide.createIcons();
}

function rebuildAddFileInput() {
    // We need to create a new DataTransfer to set files on the input
    const dt = new DataTransfer();
    addFiles.forEach(f => dt.items.add(f));
    document.getElementById('add_gambar_input').files = dt.files;
}

// ─── Edit Product — New Images ───────────────────────────────
let editNewFiles = [];

function handleEditNewImages(input) {
    const newFiles = Array.from(input.files);
    editNewFiles = editNewFiles.concat(newFiles);
    renderEditNewPreviews();
    input.value = '';
}

function renderEditNewPreviews() {
    const grid = document.getElementById('edit_new_preview_grid');

    if (editNewFiles.length === 0) {
        grid.style.display = 'none';
        rebuildEditFileInput();
        return;
    }

    grid.style.display = 'grid';
    grid.innerHTML = '';

    editNewFiles.forEach((file, idx) => {
        const item = document.createElement('div');
        item.className = 'upload-preview-item';

        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        item.appendChild(img);

        const label = document.createElement('span');
        label.className = 'main-badge';
        label.textContent = 'Baru';
        label.style.background = 'hsl(155 80% 45%)';
        item.appendChild(label);

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'upload-preview-remove';
        removeBtn.innerHTML = '&times;';
        removeBtn.onclick = function() {
            editNewFiles.splice(idx, 1);
            renderEditNewPreviews();
        };
        item.appendChild(removeBtn);

        grid.appendChild(item);
    });

    rebuildEditFileInput();
    lucide.createIcons();
}

function rebuildEditFileInput() {
    const dt = new DataTransfer();
    editNewFiles.forEach(f => dt.items.add(f));
    document.getElementById('edit_gambar_input').files = dt.files;
}
</script>
@endpush
@endsection
