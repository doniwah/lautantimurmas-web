@extends('layouts.app')
@section('title', 'Barang Masuk')
@section('subtitle', 'Catat dan kelola stok masuk')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold">Riwayat Stok Masuk</h3>
        <button onclick="showModal('addStockInModal')" class="btn-primary flex items-center gap-2">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah Stok Masuk
        </button>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Supplier</th>
                    <th>Qty</th>
                    <th>Harga Beli</th>
                    <th>Total</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockIns as $si)
                <tr>
                    <td>{{ $si->tanggal->format('d/m/Y H:i') }}</td>
                    <td>{{ $si->product->nama_produk ?? '-' }}</td>
                    <td>{{ $si->supplier->nama ?? '-' }}</td>
                    <td>{{ $si->qty }}</td>
                    <td>Rp {{ number_format($si->harga_beli, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($si->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $si->catatan ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted-foreground py-8">Belum ada data stok masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $stockIns->links() }}
</div>

{{-- Add Modal --}}
<div id="addStockInModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Tambah Stok Masuk</h3>
            <button onclick="hideModal('addStockInModal')" class="p-1 rounded hover:bg-secondary"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>
        <form method="POST" action="{{ route('stock-in.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="form-label">Produk *</label>
                <select name="product_id" class="form-input" required>
                    <option value="">Pilih Produk</option>
                    @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->nama_produk }} (Stok: {{ $p->stok }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Supplier</label>
                <select name="supplier_id" class="form-input">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $s)
                    <option value="{{ $s->id }}">{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Jumlah *</label>
                    <input type="number" name="qty" class="form-input" required min="1">
                </div>
                <div>
                    <label class="form-label">Harga Beli per Unit *</label>
                    <input type="number" name="harga_beli" class="form-input" required min="0">
                </div>
            </div>
            <div>
                <label class="form-label">Tanggal *</label>
                <input type="datetime-local" name="tanggal" class="form-input" value="{{ now()->format('Y-m-d\TH:i') }}" required>
            </div>
            <div>
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-input" rows="2"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="hideModal('addStockInModal')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
