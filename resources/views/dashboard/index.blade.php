@extends('layouts.app')
@section('title', 'Dashboard')
@section('subtitle', 'Berikut ringkasan inventori Anda.')

@section('content')
<div class="space-y-6">
    {{-- Metrics Grid --}}
    <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Total Produk</p>
                    <p class="text-2xl font-bold text-foreground">{{ number_format($totalProducts) }}</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10">
                    <i data-lucide="package" class="h-6 w-6 text-primary"></i>
                </div>
            </div>
        </div>
        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Total Stok</p>
                    <p class="text-2xl font-bold text-foreground">{{ number_format($totalStock) }} pcs</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-secondary">
                    <i data-lucide="boxes" class="h-6 w-6 text-foreground"></i>
                </div>
            </div>
        </div>
        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Nilai Aset</p>
                    <p class="text-2xl font-bold text-success">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-success/10">
                    <i data-lucide="wallet" class="h-6 w-6 text-success"></i>
                </div>
            </div>
        </div>
        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Stok Menipis</p>
                    <p class="text-2xl font-bold text-warning">{{ $lowStockCount }}</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-warning/10">
                    <i data-lucide="alert-triangle" class="h-6 w-6 text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Secondary Metrics --}}
    <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Barang Masuk</p>
                    <p class="text-2xl font-bold text-foreground">{{ number_format($monthlyStockIn) }}</p>
                    <p class="text-xs text-muted-foreground">bulan ini</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-success/10">
                    <i data-lucide="trending-up" class="h-5 w-5 text-success"></i>
                </div>
            </div>
        </div>
        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Barang Keluar</p>
                    <p class="text-2xl font-bold text-foreground">{{ number_format($monthlyStockOut) }}</p>
                    <p class="text-xs text-muted-foreground">bulan ini</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-chart2/10">
                    <i data-lucide="trending-down" class="h-5 w-5 text-chart2"></i>
                </div>
            </div>
        </div>
        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Pendapatan</p>
                    <p class="text-2xl font-bold text-foreground">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                    <p class="text-xs text-muted-foreground">bulan ini</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-chart4/10">
                    <i data-lucide="wallet" class="h-5 w-5 text-chart4"></i>
                </div>
            </div>
        </div>
        <div class="metric-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Keuntungan</p>
                    <p class="text-2xl font-bold text-success">Rp {{ number_format($monthlyProfit, 0, ',', '.') }}</p>
                    <p class="text-xs text-muted-foreground">bulan ini</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-success/10">
                    <i data-lucide="trending-up" class="h-5 w-5 text-success"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Average Sales --}}
    <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        @foreach(['daily' => ['label' => '1 Hari', 'suffix' => 'pcs'], 'weekly' => ['label' => '7 Hari', 'suffix' => 'pcs/hr'], 'monthly' => ['label' => '30 Hari', 'suffix' => 'pcs/hr']] as $key => $meta)
        <div class="metric-card">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm font-medium text-muted-foreground">Rata-rata Terjual ({{ $meta['label'] }})</p>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10">
                    <i data-lucide="trending-up" class="h-4 w-4 text-primary"></i>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div class="border-r border-border pr-2">
                    <p class="text-[10px] uppercase tracking-wider text-muted-foreground">Satuan</p>
                    <p class="text-xl font-bold">{{ $averageSales[$key]['product'] }} <span class="text-[10px] font-normal">{{ $meta['suffix'] }}</span></p>
                </div>
                <div class="pl-2">
                    <p class="text-[10px] uppercase tracking-wider text-muted-foreground">Bundling</p>
                    <p class="text-xl font-bold">{{ $averageSales[$key]['bundle'] }} <span class="text-[10px] font-normal">{{ $meta['suffix'] }}</span></p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Stock Flow Chart --}}
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="metric-card">
            <h3 class="text-lg font-semibold mb-4">Alur Stok (6 Bulan)</h3>
            <div class="space-y-3">
                @foreach($stockFlow as $flow)
                <div class="flex items-center gap-3">
                    <span class="text-sm text-muted-foreground w-10">{{ $flow['month'] }}</span>
                    <div class="flex-1 flex gap-1">
                        <div class="h-6 rounded bg-success/60 flex items-center justify-center text-xs text-white" style="width: {{ max(($flow['masuk'] / max(collect($stockFlow)->max('masuk'), 1)) * 100, 5) }}%">
                            {{ $flow['masuk'] }}
                        </div>
                        <div class="h-6 rounded bg-chart2/60 flex items-center justify-center text-xs text-white" style="width: {{ max(($flow['keluar'] / max(collect($stockFlow)->max('keluar'), 1)) * 100, 5) }}%">
                            {{ $flow['keluar'] }}
                        </div>
                    </div>
                </div>
                @endforeach
                <div class="flex gap-4 mt-2 text-xs text-muted-foreground">
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-success/60"></span> Masuk</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-chart2/60"></span> Keluar</span>
                </div>
            </div>
        </div>

        {{-- Top Products --}}
        <div class="metric-card">
            <h3 class="text-lg font-semibold mb-4">Produk Terlaris</h3>
            @if(count($topProducts['products']) > 0)
            <div class="space-y-2 mb-4">
                <p class="text-xs font-semibold text-muted-foreground uppercase">Produk Satuan</p>
                @foreach($topProducts['products'] as $tp)
                <div class="flex items-center justify-between py-1">
                    <span class="text-sm">{{ $tp['name'] }}</span>
                    <span class="badge badge-primary">{{ $tp['sold'] }} terjual</span>
                </div>
                @endforeach
            </div>
            @endif
            @if(count($topProducts['bundles']) > 0)
            <div class="space-y-2">
                <p class="text-xs font-semibold text-muted-foreground uppercase">Bundling</p>
                @foreach($topProducts['bundles'] as $tb)
                <div class="flex items-center justify-between py-1">
                    <span class="text-sm">{{ $tb['name'] }}</span>
                    <span class="badge badge-success">{{ $tb['sold'] }} terjual</span>
                </div>
                @endforeach
            </div>
            @endif
            @if(count($topProducts['products']) === 0 && count($topProducts['bundles']) === 0)
            <p class="text-sm text-muted-foreground">Belum ada data penjualan.</p>
            @endif
        </div>
    </div>

    {{-- Bottom Row --}}
    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Low Stock Alert --}}
        <div class="metric-card">
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i data-lucide="alert-triangle" class="h-5 w-5 text-warning"></i> Stok Menipis
            </h3>
            @if($lowStockProducts->count() > 0)
            <div class="space-y-2">
                @foreach($lowStockProducts as $p)
                <div class="flex items-center justify-between py-1.5 border-b border-border last:border-0">
                    <span class="text-sm">{{ $p->nama_produk }}</span>
                    <span class="badge {{ $p->stok <= 0 ? 'badge-destructive' : 'badge-warning' }}">
                        {{ $p->stok }} / {{ $p->stok_minimum }}
                    </span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-muted-foreground">Semua stok aman.</p>
            @endif
        </div>

        {{-- Recent Activity --}}
        <div class="metric-card">
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i data-lucide="activity" class="h-5 w-5 text-primary"></i> Aktivitas Terbaru
            </h3>
            @if($recentActivity->count() > 0)
            <div class="space-y-3">
                @foreach($recentActivity as $act)
                <div class="flex items-start gap-3 py-1.5 border-b border-border last:border-0">
                    <div class="flex-1">
                        <p class="text-sm">{{ $act->aktivitas }}</p>
                        <p class="text-xs text-muted-foreground mt-0.5">
                            {{ $act->user->nama ?? 'System' }} • {{ $act->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-muted-foreground">Belum ada aktivitas.</p>
            @endif
        </div>
    </div>
</div>
@endsection
