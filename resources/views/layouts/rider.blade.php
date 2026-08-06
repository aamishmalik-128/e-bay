<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Prevent Browser Back-Button Cache of Stale Form Pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'eBay') }} — Rider Delivery Portal</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Outfit', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col antialiased" x-data="{ mobileMenu: false }">

    <!-- Top Status Bar -->
    <div class="bg-slate-900 border-b border-slate-800 py-2 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-slate-300 font-semibold">Rider Express Fulfillment Network</span>
            </div>
            <div class="flex items-center gap-4 text-slate-400">
                <span><i class="fa-solid fa-shield-halved text-emerald-400 me-1"></i> Verified Rider Account</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="sticky top-0 z-50 bg-slate-950/90 backdrop-blur-xl border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-20">
                
                <!-- Logo -->
                <div class="flex items-center gap-6">
                    <a href="{{ route('rider.dashboard') }}" class="flex items-center gap-2">
                        <span class="font-heading font-black text-2xl text-white">
                            eBay<span class="text-amber-400">.</span>
                        </span>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider bg-amber-500/10 text-amber-400 border border-amber-500/20 px-2 py-0.5 rounded-full flex items-center gap-1">
                            <i class="fa-solid fa-motorcycle"></i> Rider
                        </span>
                    </a>

                    <!-- Nav Links -->
                    <nav class="hidden md:flex items-center gap-1">
                        <a href="{{ route('rider.dashboard') }}" 
                           class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('rider.dashboard') ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'text-slate-400 hover:text-white hover:bg-slate-900' }}">
                            <i class="fa-solid fa-gauge-high me-1.5"></i> Dashboard
                        </a>
                        <a href="{{ route('rider.pool.index') }}" 
                           class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('rider.pool.*') ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'text-slate-400 hover:text-white hover:bg-slate-900' }}">
                            <i class="fa-solid fa-boxes-stacked me-1.5"></i> Available Pool
                        </a>
                    </nav>
                </div>

                <!-- Right User Dropdown -->
                <div class="hidden md:flex items-center gap-4">
                    <div class="flex items-center gap-3 bg-slate-900 border border-slate-800 rounded-full px-4 py-1.5">
                        <div class="w-7 h-7 rounded-full bg-amber-500 text-slate-950 font-black text-xs flex items-center justify-center">
                            {{ strtoupper(substr(Auth::user()->name ?? 'Rider', 0, 1)) }}
                        </div>
                        <span class="text-xs font-bold text-slate-200">{{ Auth::user()->name }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-2.5 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-xl transition-all" title="Sign Out">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenu = !mobileMenu" class="md:hidden w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300">
                    <i class="fa-solid fa-bars" x-show="!mobileMenu"></i>
                    <i class="fa-solid fa-xmark" x-show="mobileMenu"></i>
                </button>

            </div>

            <!-- Mobile Menu Dropdown -->
            <div x-show="mobileMenu" x-transition class="md:hidden pb-6 pt-2 border-t border-slate-800 space-y-2">
                <a href="{{ route('rider.dashboard') }}" class="block p-3 rounded-xl text-xs font-bold text-slate-200 bg-slate-900">
                    <i class="fa-solid fa-gauge-high text-amber-400 me-2"></i> Dashboard
                </a>
                <a href="{{ route('rider.pool.index') }}" class="block p-3 rounded-xl text-xs font-bold text-slate-200 bg-slate-900">
                    <i class="fa-solid fa-boxes-stacked text-amber-400 me-2"></i> Available Pool
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left p-3 rounded-xl text-xs font-bold text-rose-400 bg-slate-900">
                        <i class="fa-solid fa-right-from-bracket me-2"></i> Sign Out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 py-8">

        @if(session('success'))
            <div class="mb-6 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-2xl p-4 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-sm"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-rose-500/10 border border-rose-500/30 text-rose-400 rounded-2xl p-4 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-sm"></i> {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-rose-500/10 border border-rose-500/30 text-rose-400 rounded-2xl p-4 text-xs font-medium space-y-1">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-900 py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} eBay Express Rider Fulfillment Portal. All rights reserved.
    </footer>

    <!-- Prevent Back-Forward Cache of Stale Forms -->
    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted || (performance && performance.getEntriesByType("navigation")[0]?.type === "back_forward")) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
