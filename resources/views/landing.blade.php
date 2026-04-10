@extends('layouts.guest')
@section('title', 'StokPro - Inventory System')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-background via-background to-primary/5">
    {{-- Header --}}
    <header class="border-b border-border bg-background/80 backdrop-blur-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg gradient-primary">
                    <i data-lucide="box" class="h-6 w-6 text-white"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-foreground">StokPro</h1>
                    <p class="text-xs text-muted-foreground">Inventory System</p>
                </div>
            </div>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 gradient-primary text-white px-4 py-2 rounded-lg font-medium shadow-glow hover:opacity-90 transition-opacity">
                Login <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>
    </header>

    {{-- Hero --}}
    <section class="container mx-auto px-4 py-20 md:py-32">
        <div class="max-w-4xl mx-auto text-center space-y-8 animate-fade-in">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-medium">
                <i data-lucide="zap" class="h-4 w-4"></i> Sistem Inventory Modern
            </div>
            <h1 class="text-4xl md:text-6xl font-bold text-foreground leading-tight">
                Kelola Inventory Bisnis Anda dengan <span class="gradient-text">Lebih Mudah</span>
            </h1>
            <p class="text-lg md:text-xl text-muted-foreground max-w-2xl mx-auto">
                StokPro membantu Anda mengelola stok, produk, dan laporan bisnis secara real-time dengan interface yang modern dan mudah digunakan.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4">
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 gradient-primary text-white px-8 py-3 rounded-lg font-medium text-lg shadow-glow hover:opacity-90 transition-opacity">
                    Mulai Sekarang <i data-lucide="arrow-right" class="h-5 w-5"></i>
                </a>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-8 pt-12 max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold gradient-text">100%</div>
                    <div class="text-sm text-muted-foreground mt-1">Real-time</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold gradient-text">24/7</div>
                    <div class="text-sm text-muted-foreground mt-1">Akses</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold gradient-text">∞</div>
                    <div class="text-sm text-muted-foreground mt-1">Produk</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="container mx-auto px-4 py-20 bg-secondary/30 rounded-3xl">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16 space-y-4">
                <h2 class="text-3xl md:text-4xl font-bold text-foreground">Fitur Unggulan</h2>
                <p class="text-lg text-muted-foreground max-w-2xl mx-auto">Semua yang Anda butuhkan untuk mengelola inventory bisnis dalam satu platform</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                $features = [
                    ['icon' => 'package', 'title' => 'Manajemen Produk', 'desc' => 'Kelola produk dan bundling dengan mudah dan efisien'],
                    ['icon' => 'trending-up', 'title' => 'Tracking Stok Real-time', 'desc' => 'Pantau stok masuk dan keluar secara real-time'],
                    ['icon' => 'bar-chart-3', 'title' => 'Laporan Lengkap', 'desc' => 'Analisis bisnis dengan laporan yang komprehensif'],
                    ['icon' => 'shield', 'title' => 'Role-Based Access', 'desc' => 'Kontrol akses dengan sistem role yang fleksibel'],
                    ['icon' => 'zap', 'title' => 'Notifikasi Otomatis', 'desc' => 'Dapatkan alert untuk stok menipis secara otomatis'],
                    ['icon' => 'check-circle-2', 'title' => 'Mudah Digunakan', 'desc' => 'Interface yang intuitif dan user-friendly'],
                ];
                @endphp
                @foreach($features as $i => $f)
                <div class="group p-6 rounded-2xl border border-border bg-card hover:shadow-lg transition-all duration-300 hover:-translate-y-1 animate-scale-in" style="animation-delay: {{ $i * 100 }}ms">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary mb-4 group-hover:scale-110 transition-transform">
                        <i data-lucide="{{ $f['icon'] }}" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-foreground mb-2">{{ $f['title'] }}</h3>
                    <p class="text-muted-foreground">{{ $f['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="container mx-auto px-4 py-20">
        <div class="max-w-4xl mx-auto text-center space-y-8 p-12 rounded-3xl bg-gradient-to-br from-primary/10 to-primary/5 border border-border">
            <h2 class="text-3xl md:text-4xl font-bold text-foreground">Siap Meningkatkan Efisiensi Bisnis Anda?</h2>
            <p class="text-lg text-muted-foreground max-w-2xl mx-auto">Bergabunglah dengan StokPro dan rasakan kemudahan mengelola inventory dengan sistem yang modern dan powerful.</p>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 gradient-primary text-white px-8 py-3 rounded-lg font-medium text-lg shadow-glow hover:opacity-90 transition-opacity">
                Login Sekarang <i data-lucide="arrow-right" class="h-5 w-5"></i>
            </a>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-border bg-secondary/30 mt-20">
        <div class="container mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg gradient-primary">
                        <i data-lucide="box" class="h-4 w-4 text-white"></i>
                    </div>
                    <span class="font-semibold text-foreground">StokPro</span>
                </div>
                <p class="text-sm text-muted-foreground">© 2026 StokPro. All rights reserved.</p>
            </div>
        </div>
    </footer>
</div>
@endsection
