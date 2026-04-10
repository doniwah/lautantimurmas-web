@extends('layouts.app')
@section('title', 'Laporan')
@section('subtitle', 'Analisis dan laporan bisnis')

@section('content')
<div class="space-y-6">
    {{-- Date Range --}}
    <div class="flex flex-wrap items-end gap-4 p-4 rounded-xl bg-card border border-border">
        <div>
            <label class="form-label">Dari</label>
            <input type="date" id="reportStart" class="form-input" value="{{ now()->startOfMonth()->format('Y-m-d') }}">
        </div>
        <div>
            <label class="form-label">Sampai</label>
            <input type="date" id="reportEnd" class="form-input" value="{{ now()->format('Y-m-d') }}">
        </div>
        <button onclick="loadReports()" class="btn-primary">Tampilkan</button>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-2 border-b border-border pb-2">
        <button onclick="showTab('stockIn')" class="tab-btn active" data-tab="stockIn">Stok Masuk</button>
        <button onclick="showTab('stockOut')" class="tab-btn" data-tab="stockOut">Stok Keluar</button>
        <button onclick="showTab('stock')" class="tab-btn" data-tab="stock">Stok Produk</button>
        <button onclick="showTab('margin')" class="tab-btn" data-tab="margin">Margin</button>
    </div>

    {{-- Report content --}}
    <div id="reportContent" class="metric-card">
        <div id="reportLoading" class="text-center py-8 text-muted-foreground">Pilih tanggal dan klik Tampilkan.</div>
        <div id="reportData" class="hidden">
            <div class="table-wrapper">
                <table class="data-table" id="reportTable">
                    <thead id="reportTableHead"></thead>
                    <tbody id="reportTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .tab-btn { padding: 0.5rem 1rem; font-size: 0.875rem; color: hsl(220 9% 46%); border-radius: 0.375rem; cursor: pointer; background: none; border: none; transition: all 0.2s; }
    .tab-btn:hover { color: hsl(224 71% 4%); background: hsl(220 14% 96%); }
    .tab-btn.active { color: hsl(252 87% 68%); background: hsl(252 87% 68% / 0.1); font-weight: 500; }
</style>

@push('scripts')
<script>
let currentTab = 'stockIn';

function showTab(tab) {
    currentTab = tab;
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.toggle('active', b.dataset.tab === tab);
    });
    loadReports();
}

function formatCurrency(v) {
    return 'Rp ' + Number(v || 0).toLocaleString('id-ID');
}

async function loadReports() {
    const start = document.getElementById('reportStart').value;
    const end = document.getElementById('reportEnd').value + 'T23:59:59';
    if (!start || !end) return;

    document.getElementById('reportLoading').textContent = 'Memuat...';
    document.getElementById('reportLoading').classList.remove('hidden');
    document.getElementById('reportData').classList.add('hidden');

    try {
        const urls = {
            stockIn: `/api/reports/stock-in?start=${start}&end=${end}`,
            stockOut: `/api/reports/stock-out?start=${start}&end=${end}`,
            stock: `/api/reports/stock?start=${start}&end=${end}`,
            margin: `/api/reports/margin?start=${start}&end=${end}`,
        };

        const resp = await fetch(urls[currentTab]);
        const data = await resp.json();

        const head = document.getElementById('reportTableHead');
        const body = document.getElementById('reportTableBody');

        if (currentTab === 'stockIn') {
            head.innerHTML = '<tr><th>Tanggal</th><th>Produk</th><th>Supplier</th><th>Qty</th><th>Total</th></tr>';
            body.innerHTML = data.map(r => `<tr>
                <td>${new Date(r.tanggal).toLocaleDateString('id-ID')}</td>
                <td>${r.product?.nama_produk || '-'}</td>
                <td>${r.supplier?.nama || '-'}</td>
                <td>${r.qty}</td>
                <td>${formatCurrency(r.total_harga)}</td>
            </tr>`).join('') || '<tr><td colspan="5" class="text-center py-4">Tidak ada data</td></tr>';
        } else if (currentTab === 'stockOut') {
            head.innerHTML = '<tr><th>Tanggal</th><th>Item</th><th>Qty</th><th>Total</th></tr>';
            body.innerHTML = data.map(r => `<tr>
                <td>${new Date(r.tanggal).toLocaleDateString('id-ID')}</td>
                <td>${r.product?.nama_produk || r.bundle?.name || '-'}</td>
                <td>${r.qty} ${r.unit || 'pcs'}</td>
                <td>${formatCurrency(r.total_harga)}</td>
            </tr>`).join('') || '<tr><td colspan="4" class="text-center py-4">Tidak ada data</td></tr>';
        } else if (currentTab === 'stock') {
            head.innerHTML = '<tr><th>Produk</th><th>Stok</th><th>Min</th><th>Masuk</th><th>Keluar</th><th>Pergerakan</th></tr>';
            body.innerHTML = data.map(r => `<tr>
                <td>${r.nama_produk}</td>
                <td>${r.stok}</td>
                <td>${r.stok_minimum}</td>
                <td class="text-success">+${r.period_in}</td>
                <td class="text-destructive">-${r.period_out}</td>
                <td>${r.period_movement >= 0 ? '+' : ''}${r.period_movement}</td>
            </tr>`).join('') || '<tr><td colspan="6" class="text-center py-4">Tidak ada data</td></tr>';
        } else if (currentTab === 'margin') {
            head.innerHTML = '<tr><th>Produk</th><th>Harga Beli</th><th>Harga Jual</th><th>Terjual</th><th>Margin</th><th>Profit</th></tr>';
            body.innerHTML = data.map(r => `<tr>
                <td>${r.nama_produk}</td>
                <td>${formatCurrency(r.harga_beli)}</td>
                <td>${formatCurrency(r.harga_jual)}</td>
                <td>${r.stok}</td>
                <td><span class="badge ${r.margin >= 0 ? 'badge-success' : 'badge-destructive'}">${r.margin_percent.toFixed(1)}%</span></td>
                <td>${formatCurrency(r.potential_profit)}</td>
            </tr>`).join('') || '<tr><td colspan="6" class="text-center py-4">Tidak ada data</td></tr>';
        }

        document.getElementById('reportLoading').classList.add('hidden');
        document.getElementById('reportData').classList.remove('hidden');
    } catch (err) {
        document.getElementById('reportLoading').textContent = 'Gagal memuat data.';
    }
}
</script>
@endpush
@endsection
