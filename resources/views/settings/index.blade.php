@extends('layouts.app')
@section('title', 'Pengaturan')
@section('subtitle', 'Konfigurasi akun dan sistem')

@section('content')
<div class="space-y-6 max-w-2xl">
    {{-- Profile --}}
    <div class="metric-card">
        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i data-lucide="user" class="h-5 w-5 text-primary"></i> Profil
        </h3>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Nama</label>
                <input type="text" name="nama" value="{{ auth()->user()->nama }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ auth()->user()->email }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Password Baru (opsional)</label>
                <input type="password" name="password" class="form-input" minlength="6">
            </div>
            <div>
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-input">
            </div>
            <button type="submit" class="btn-primary">Simpan Profil</button>
        </form>
    </div>

    {{-- Preferences --}}
    <div class="metric-card">
        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i data-lucide="sliders-horizontal" class="h-5 w-5 text-primary"></i> Preferensi
        </h3>
        <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
            @csrf
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="hidden" name="low_stock_alerts" value="0">
                <input type="checkbox" name="low_stock_alerts" value="1"
                    {{ $settings->low_stock_alerts ? 'checked' : '' }}
                    class="rounded border-border bg-secondary text-primary focus:ring-primary w-5 h-5">
                <div>
                    <p class="text-sm font-medium">Notifikasi Stok Menipis</p>
                    <p class="text-xs text-muted-foreground">Tampilkan peringatan ketika stok di bawah minimum</p>
                </div>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="hidden" name="auto_backup" value="0">
                <input type="checkbox" name="auto_backup" value="1"
                    {{ $settings->auto_backup ? 'checked' : '' }}
                    class="rounded border-border bg-secondary text-primary focus:ring-primary w-5 h-5">
                <div>
                    <p class="text-sm font-medium">Auto Backup</p>
                    <p class="text-xs text-muted-foreground">Backup otomatis data secara berkala</p>
                </div>
            </label>
            <button type="submit" class="btn-primary">Simpan Preferensi</button>
        </form>
    </div>

    {{-- Backup --}}
    <div class="metric-card">
        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i data-lucide="download" class="h-5 w-5 text-primary"></i> Backup Data
        </h3>
        <p class="text-sm text-muted-foreground mb-4">Download seluruh data inventori dalam format JSON.</p>
        <a href="{{ route('settings.backup') }}" class="btn-primary inline-flex items-center gap-2">
            <i data-lucide="download" class="h-4 w-4"></i> Download Backup
        </a>
    </div>
</div>
@endsection
