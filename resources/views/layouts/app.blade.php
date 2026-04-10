<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StokPro') - Inventory System</title>
    <meta name="description" content="StokPro - Sistem Manajemen Inventori Modern">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        border: 'hsl(220 13% 91%)',
                        input: 'hsl(220 13% 91%)',
                        ring: 'hsl(252 87% 68%)',
                        background: 'hsl(0 0% 100%)',
                        foreground: 'hsl(224 71% 4%)',
                        primary: { DEFAULT: 'hsl(252 87% 68%)', foreground: 'hsl(0 0% 100%)' },
                        secondary: { DEFAULT: 'hsl(220 14% 96%)', foreground: 'hsl(224 71% 4%)' },
                        destructive: { DEFAULT: 'hsl(0 62.8% 50.6%)', foreground: 'hsl(0 0% 100%)' },
                        muted: { DEFAULT: 'hsl(220 14% 96%)', foreground: 'hsl(220 9% 46%)' },
                        accent: { DEFAULT: 'hsl(220 14% 96%)', foreground: 'hsl(224 71% 4%)' },
                        card: { DEFAULT: 'hsl(0 0% 100%)', foreground: 'hsl(224 71% 4%)' },
                        success: 'hsl(142 76% 36%)',
                        warning: 'hsl(38 92% 50%)',
                        chart1: 'hsl(252 87% 68%)',
                        chart2: 'hsl(0 62.8% 50.6%)',
                        chart3: 'hsl(38 92% 50%)',
                        chart4: 'hsl(173 58% 39%)',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: hsl(220 14% 97%); color: hsl(224 71% 4%); }
        .gradient-primary { background: linear-gradient(135deg, hsl(252 87% 68%), hsl(280 87% 65%)); }
        .gradient-text { background: linear-gradient(135deg, hsl(252 87% 68%), hsl(280 87% 65%)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .shadow-glow { box-shadow: 0 0 20px rgba(139, 92, 246, 0.3); }
        .sidebar-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.75rem; border-radius: 0.5rem; color: hsl(220 9% 46%); transition: all 0.2s; font-size: 0.875rem; }
        .sidebar-link:hover { background: hsl(220 14% 96%); color: hsl(224 71% 4%); }
        .sidebar-link.active { background: hsl(252 87% 68% / 0.1); color: hsl(252 87% 68%); font-weight: 500; }
        .btn-primary { background: linear-gradient(135deg, hsl(252 87% 68%), hsl(280 87% 65%)); color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 500; font-size: 0.875rem; transition: all 0.2s; border: none; cursor: pointer; }
        .btn-primary:hover { opacity: 0.9; box-shadow: 0 0 20px rgba(139, 92, 246, 0.3); }
        .btn-secondary { background: hsl(220 14% 96%); color: hsl(224 71% 4%); padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 500; font-size: 0.875rem; border: 1px solid hsl(220 13% 91%); cursor: pointer; transition: all 0.2s; }
        .btn-secondary:hover { background: hsl(220 14% 92%); }
        .btn-danger { background: hsl(0 62.8% 50.6%); color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 500; font-size: 0.875rem; border: none; cursor: pointer; transition: all 0.2s; }
        .btn-danger:hover { opacity: 0.9; }
        .form-input { width: 100%; padding: 0.5rem 0.75rem; background: #ffffff; border: 1px solid hsl(220 13% 91%); border-radius: 0.5rem; color: hsl(224 71% 4%); font-size: 0.875rem; outline: none; transition: border-color 0.2s; }
        .form-input:focus { border-color: hsl(252 87% 68%); box-shadow: 0 0 0 2px hsl(252 87% 68% / 0.2); }
        .form-label { display: block; font-size: 0.875rem; font-weight: 500; color: hsl(224 71% 4%); margin-bottom: 0.375rem; }
        .table-wrapper { overflow-x: auto; border-radius: 0.75rem; border: 1px solid hsl(220 13% 91%); }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: hsl(220 9% 46%); background: hsl(220 14% 98%); border-bottom: 1px solid hsl(220 13% 91%); }
        .data-table td { padding: 0.75rem 1rem; font-size: 0.875rem; border-bottom: 1px solid hsl(220 13% 91%); }
        .data-table tr:hover td { background: hsl(220 14% 98%); }
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(4px); z-index: 50; display: none; align-items: center; justify-content: center; }
        .modal-overlay.show { display: flex; }
        .modal-content { background: #ffffff; border: 1px solid hsl(220 13% 91%); border-radius: 1rem; padding: 1.5rem; width: 100%; max-width: 32rem; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15); }
        .badge { padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; }
        .badge-success { background: hsl(142 76% 36% / 0.1); color: hsl(142 76% 36%); }
        .badge-warning { background: hsl(38 92% 50% / 0.1); color: hsl(38 80% 40%); }
        .badge-destructive { background: hsl(0 62.8% 50.6% / 0.1); color: hsl(0 62.8% 50.6%); }
        .badge-primary { background: hsl(252 87% 68% / 0.1); color: hsl(252 87% 68%); }
        .metric-card { border-radius: 0.75rem; border: 1px solid hsl(220 13% 91%); background: #ffffff; padding: 1.25rem; }
        .alert-success { padding: 0.75rem 1rem; border-radius: 0.5rem; background: hsl(142 76% 36% / 0.1); color: hsl(142 76% 30%); border: 1px solid hsl(142 76% 36% / 0.2); margin-bottom: 1rem; }
        .alert-error { padding: 0.75rem 1rem; border-radius: 0.5rem; background: hsl(0 62.8% 50.6% / 0.1); color: hsl(0 62.8% 45%); border: 1px solid hsl(0 62.8% 50.6% / 0.2); margin-bottom: 1rem; }
        select.form-input { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.5rem center; padding-right: 2rem; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-card border-r border-border transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
            <div class="flex flex-col h-full">
                {{-- Logo --}}
                <div class="flex items-center gap-3 px-4 py-5 border-b border-border">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg gradient-primary">
                        <i data-lucide="box" class="h-6 w-6 text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-foreground">StokPro</h1>
                        <p class="text-xs text-muted-foreground">Inventory System</p>
                    </div>
                </div>

                {{-- Nav --}}
                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i data-lucide="layout-dashboard" class="h-5 w-5"></i> Dashboard
                    </a>
                    <a href="{{ route('products.index') }}" class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i data-lucide="package" class="h-5 w-5"></i> Produk
                    </a>
                    <a href="{{ route('bundles.index') }}" class="sidebar-link {{ request()->routeIs('bundles.*') ? 'active' : '' }}">
                        <i data-lucide="gift" class="h-5 w-5"></i> Bundling
                    </a>

                    <div class="pt-3 pb-1">
                        <p class="px-3 text-xs font-semibold uppercase tracking-wider text-muted-foreground">Transaksi</p>
                    </div>
                    <a href="{{ route('stock-in.index') }}" class="sidebar-link {{ request()->routeIs('stock-in.*') ? 'active' : '' }}">
                        <i data-lucide="arrow-down-to-line" class="h-5 w-5"></i> Barang Masuk
                    </a>
                    <a href="{{ route('stock-out.index') }}" class="sidebar-link {{ request()->routeIs('stock-out.*') ? 'active' : '' }}">
                        <i data-lucide="arrow-up-from-line" class="h-5 w-5"></i> Barang Keluar
                    </a>

                    <div class="pt-3 pb-1">
                        <p class="px-3 text-xs font-semibold uppercase tracking-wider text-muted-foreground">Laporan</p>
                    </div>
                    <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i data-lucide="bar-chart-3" class="h-5 w-5"></i> Laporan
                    </a>
                    <a href="{{ route('history.index') }}" class="sidebar-link {{ request()->routeIs('history.*') ? 'active' : '' }}">
                        <i data-lucide="history" class="h-5 w-5"></i> Riwayat
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                        <i data-lucide="truck" class="h-5 w-5"></i> Supplier
                    </a>

                    @if(auth()->user()->isOwner())
                    <div class="pt-3 pb-1">
                        <p class="px-3 text-xs font-semibold uppercase tracking-wider text-muted-foreground">Admin</p>
                    </div>
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i data-lucide="users" class="h-5 w-5"></i> Pengguna
                    </a>
                    <a href="{{ route('admin-permissions') }}" class="sidebar-link {{ request()->routeIs('admin-permissions') ? 'active' : '' }}">
                        <i data-lucide="shield-check" class="h-5 w-5"></i> Hak Akses
                    </a>
                    @endif

                    <div class="pt-3 pb-1">
                        <p class="px-3 text-xs font-semibold uppercase tracking-wider text-muted-foreground">Lainnya</p>
                    </div>
                    <a href="{{ route('settings.index') }}" class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <i data-lucide="settings" class="h-5 w-5"></i> Pengaturan
                    </a>
                </nav>
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex-1 lg:ml-64">
            {{-- Header --}}
            <header class="sticky top-0 z-30 border-b border-border bg-background/80 backdrop-blur-sm">
                <div class="flex items-center justify-between px-4 py-3 lg:px-6">
                    <div class="flex items-center gap-3">
                        <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="lg:hidden p-2 rounded-lg hover:bg-secondary">
                            <i data-lucide="menu" class="h-5 w-5"></i>
                        </button>
                        <div>
                            <h2 class="text-lg font-semibold text-foreground">@yield('title')</h2>
                            <p class="text-sm text-muted-foreground">@yield('subtitle', '')</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-foreground">{{ auth()->user()->nama }}</p>
                            <p class="text-xs text-muted-foreground capitalize">{{ auth()->user()->role }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-2 rounded-lg hover:bg-secondary text-muted-foreground hover:text-foreground transition-colors" title="Logout">
                                <i data-lucide="log-out" class="h-5 w-5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="p-4 lg:p-6 animate-fade-in">
                @if(session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert-error">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert-error">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Mobile overlay --}}
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden" onclick="document.getElementById('sidebar').classList.add('-translate-x-full'); this.classList.add('hidden')"></div>

    <script>
        lucide.createIcons();

        // CSRF token for fetch requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function showModal(id) {
            document.getElementById(id).classList.add('show');
        }
        function hideModal(id) {
            document.getElementById(id).classList.remove('show');
        }
    </script>
    @stack('scripts')
</body>
</html>
