@extends('layouts.app')
@section('title', 'Bundling')
@section('subtitle', 'Kelola paket bundling produk')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold">{{ $bundles->count() }} Bundle</h3>
        <button onclick="showModal('addBundleModal')" class="btn-primary flex items-center gap-2">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah Bundle
        </button>
    </div>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($bundles as $bundle)
        <div class="metric-card">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h4 class="font-semibold text-foreground">{{ $bundle->name }}</h4>
                    <span class="badge {{ $bundle->kategori === 'hampers' ? 'badge-primary' : 'badge-success' }}">{{ ucfirst($bundle->kategori) }}</span>
                </div>
                <div class="flex gap-1">
                    <button onclick="editBundle({{ $bundle->toJson() }})" class="p-1.5 rounded hover:bg-secondary"><i data-lucide="pencil" class="h-4 w-4"></i></button>
                    <form method="POST" action="{{ route('bundles.destroy', $bundle) }}" onsubmit="return confirm('Yakin?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-1.5 rounded hover:bg-destructive/20 text-destructive"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                    </form>
                </div>
            </div>
            <p class="text-lg font-bold text-success mb-3">Rp {{ number_format($bundle->harga_jual, 0, ',', '.') }}</p>
            <div class="space-y-1">
                <p class="text-xs font-semibold text-muted-foreground uppercase">Isi Bundle:</p>
                @foreach($bundle->items as $item)
                <div class="flex items-center justify-between text-sm py-0.5">
                    <span>{{ $item->product->nama_produk ?? 'Deleted' }}</span>
                    <span class="text-muted-foreground">x{{ $item->qty }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-muted-foreground">Belum ada bundle.</div>
        @endforelse
    </div>
</div>

{{-- Add Bundle Modal --}}
<div id="addBundleModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Tambah Bundle</h3>
            <button onclick="hideModal('addBundleModal')" class="p-1 rounded hover:bg-secondary"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>
        <form method="POST" action="{{ route('bundles.store') }}" id="addBundleForm" class="space-y-4">
            @csrf
            <div>
                <label class="form-label">Nama Bundle *</label>
                <input type="text" name="name" class="form-input" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Kategori *</label>
                    <select name="kategori" class="form-input" required>
                        <option value="hampers">Hampers</option>
                        <option value="goodiebag">Goodie Bag</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Harga Jual *</label>
                    <input type="number" name="harga_jual" class="form-input" required min="0">
                </div>
            </div>
            <div>
                <label class="form-label">Isi Bundle</label>
                <div id="bundleItems" class="space-y-2">
                    <div class="flex gap-2 items-end">
                        <div class="flex-1">
                            <select name="items[0][product_id]" class="form-input" required>
                                <option value="">Pilih Produk</option>
                                @foreach($products as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_produk }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-20">
                            <input type="number" name="items[0][qty]" class="form-input" placeholder="Qty" value="1" min="1" required>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="addBundleItem()" class="mt-2 text-sm text-primary hover:underline">+ Tambah Item</button>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="hideModal('addBundleModal')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let bundleItemIdx = 1;
function addBundleItem() {
    const container = document.getElementById('bundleItems');
    const html = `<div class="flex gap-2 items-end">
        <div class="flex-1">
            <select name="items[${bundleItemIdx}][product_id]" class="form-input" required>
                <option value="">Pilih Produk</option>
                @foreach($products as $p)
                <option value="{{ $p->id }}">{{ $p->nama_produk }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-20">
            <input type="number" name="items[${bundleItemIdx}][qty]" class="form-input" placeholder="Qty" value="1" min="1" required>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="p-2 text-destructive hover:bg-destructive/10 rounded"><i data-lucide="x" class="h-4 w-4"></i></button>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    bundleItemIdx++;
    lucide.createIcons();
}
</script>
@endpush
@endsection
