<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                        background: 'hsl(220 14% 97%)',
                        foreground: 'hsl(224 71% 4%)',
                        primary: { DEFAULT: 'hsl(252 87% 68%)', foreground: 'hsl(0 0% 100%)' },
                        secondary: { DEFAULT: 'hsl(220 14% 96%)', foreground: 'hsl(224 71% 4%)' },
                        muted: { DEFAULT: 'hsl(220 14% 96%)', foreground: 'hsl(220 9% 46%)' },
                        card: { DEFAULT: 'hsl(0 0% 100%)', foreground: 'hsl(224 71% 4%)' },
                        destructive: { DEFAULT: 'hsl(0 62.8% 50.6%)', foreground: 'hsl(0 0% 100%)' },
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
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.5s ease-out; }
        @keyframes scaleIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        .animate-scale-in { animation: scaleIn 0.4s ease-out both; }
    </style>
</head>
<body class="min-h-screen">
    @yield('content')
    <script>lucide.createIcons();</script>
</body>
</html>
