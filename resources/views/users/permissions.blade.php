@extends('layouts.app')
@section('title', 'Hak Akses Admin')
@section('subtitle', 'Atur izin akses untuk admin')

@section('content')
<div class="space-y-6">
    @forelse($admins as $admin)
    <div class="metric-card">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-semibold text-foreground">{{ $admin->nama }}</h3>
                <p class="text-sm text-muted-foreground">{{ $admin->email }}</p>
            </div>
            <span class="badge badge-success">Admin</span>
        </div>

        <form method="POST" action="{{ route('users.update-permissions', $admin) }}">
            @csrf @method('PUT')

            @php
            $permissions = $admin->permissions ?? [];
            $allPerms = ['dashboard', 'products', 'bundles', 'stock_in', 'stock_out', 'reports', 'history', 'suppliers', 'settings'];
            $permLabels = [
                'dashboard' => 'Dashboard',
                'products' => 'Produk',
                'bundles' => 'Bundling',
                'stock_in' => 'Barang Masuk',
                'stock_out' => 'Barang Keluar',
                'reports' => 'Laporan',
                'history' => 'Riwayat',
                'suppliers' => 'Supplier',
                'settings' => 'Pengaturan',
            ];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-4">
                @foreach($allPerms as $perm)
                <label class="flex items-center gap-2 text-sm cursor-pointer">
                    <input type="hidden" name="permissions[{{ $perm }}]" value="0">
                    <input type="checkbox" name="permissions[{{ $perm }}]" value="1"
                        {{ !empty($permissions[$perm]) ? 'checked' : '' }}
                        class="rounded border-border bg-secondary text-primary focus:ring-primary">
                    {{ $permLabels[$perm] ?? $perm }}
                </label>
                @endforeach
            </div>

            <button type="submit" class="btn-primary text-sm">Simpan Permissions</button>
        </form>
    </div>
    @empty
    <div class="text-center py-12 text-muted-foreground">
        Belum ada admin yang terdaftar.
    </div>
    @endforelse
</div>
@endsection
