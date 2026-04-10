@extends('layouts.app')
@section('title', 'Barang Keluar')
@section('subtitle', 'Catat dan kelola stok keluar')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold">Riwayat Stok Keluar</h3>
        <button onclick="showModal('addStockOutModal')" class="btn-primary flex items-center gap-2">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah Stok Keluar
        </button>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Item</th>
                    <th>Tipe</th>
                    <th>Qty</th>
                    <th>Total Harga</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockOuts as $so)
                <tr>
                    <td>{{ $so->tanggal->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($so->product)
                            {{ $so->product->nama_produk }}
                        @elseif($so->bundle)
                            <span class="badge badge-primary">BUNDLE</span> {{ $so->bundle->name }}
                        @else - @endif
                    </td>
                    <td>{{ $so->product_id ? 'Produk' : 'Bundle' }}</td>
                    <td>{{ $so->qty }} {{ $so->unit ?? 'pcs' }}</td>
                    <td>Rp {{ number_format($so->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $so->catatan ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted-foreground py-8">Belum ada data stok keluar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $stockOuts->links() }}
</div>

{{-- Add Modal --}}
<div id="addStockOutModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Tambah Stok Keluar</h3>
            <button onclick="hideModal('addStockOutModal')" class="p-1 rounded hover:bg-secondary"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>
        <form method="POST" action="{{ route('stock-out.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="form-label">Tipe *</label>
                <select name="type" id="soType" class="form-input" required onchange="toggleStockOutType()">
                    <option value="product">Produk Satuan</option>
                    <option value="bundle">Bundle</option>
                </select>
            </div>
            <div id="soProductFields">
                <label class="form-label">Produk *</label>
                <select name="product_id" class="form-input">
                    <option value="">Pilih Produk</option>
                    @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->nama_produk }} (Stok: {{ $p->stok }})</option>
                    @endforeach
                </select>
                <div class="mt-3 grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Harga Jual per Unit</label>
                        <input type="number" name="harga_jual_per_unit" class="form-input" min="0">
                    </div>
                    <div>
                        <label class="form-label">Unit</label>
                        <select name="unit" class="form-input">
                            <option value="pcs">Pcs</option>
                            <option value="pack">Pack</option>
                            <option value="dus">Dus</option>
                        </select>
                    </div>
                </div>
            </div>
            <div id="soBundleFields" style="display:none">
                <label class="form-label">Bundle *</label>
                <select name="bundle_id" class="form-input">
                    <option value="">Pilih Bundle</option>
                    @foreach($bundles as $b)
                    <option value="{{ $b->id }}">{{ $b->name }} (Rp {{ number_format($b->harga_jual, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Jumlah *</label>
                    <input type="number" name="qty" class="form-input" required min="1">
                </div>
                <div>
                    <label class="form-label">Tanggal *</label>
                    <input type="datetime-local" name="tanggal" class="form-input" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                </div>
            </div>
            <div>
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-input" rows="2"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="hideModal('addStockOutModal')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleStockOutType() {
    const type = document.getElementById('soType').value;
    document.getElementById('soProductFields').style.display = type === 'product' ? '' : 'none';
    document.getElementById('soBundleFields').style.display = type === 'bundle' ? '' : 'none';
}
</script>
@endpush
@endsection
