<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Prevent Browser Back-Button Cache of Stale Form Pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Seller Control Center — {{ config('app.name', 'eBay') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            400: '#38bdf8',
                            500: '#0284c7',
                            600: '#0284c7',
                        }
                    },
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
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex antialiased" x-data="{ sidebarOpen: false }">

    <!-- Sidebar Navigation -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" 
           class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-slate-900 border-r border-slate-800 flex flex-col transition-transform duration-300 ease-in-out">
        
        <!-- Sidebar Brand -->
        <div class="h-20 px-6 flex items-center justify-between border-b border-slate-800">
            <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2">
                <span class="font-heading font-black text-2xl text-white tracking-tight">
                    eBay<span class="text-emerald-400">.</span>
                </span>
                <span class="text-[10px] font-extrabold uppercase tracking-wider bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-0.5 rounded-full">
                    Vendor
                </span>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- Store Quick Badge -->
        @php
            $currentStore = Auth::user()->store;
        @endphp
        @if($currentStore)
            <div class="p-4 mx-4 mt-4 bg-slate-950/80 border border-slate-800 rounded-2xl flex items-center gap-3">
                @if($currentStore->logo)
                    <img src="{{ asset('storage/' . $currentStore->logo) }}" alt="{{ $currentStore->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-700 shrink-0">
                @else
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 font-bold flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-store text-base"></i>
                    </div>
                @endif
                <div class="overflow-hidden flex-1">
                    <h4 class="text-xs font-bold text-white truncate">{{ $currentStore->name }}</h4>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        @if($currentStore->status === 'approved')
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span class="text-[10px] text-emerald-400 font-semibold uppercase">Verified</span>
                        @elseif($currentStore->status === 'pending')
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span class="text-[10px] text-amber-400 font-semibold uppercase">In Review</span>
                        @else
                            <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                            <span class="text-[10px] text-rose-400 font-semibold uppercase">{{ ucfirst($currentStore->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Sidebar Navigation Items -->
        <nav class="flex-1 px-4 py-4 space-y-1.5 overflow-y-auto">
            <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('seller.dashboard') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                <i class="fa-solid fa-chart-pie text-sm"></i> Dashboard
            </a>

            <a href="{{ route('seller.store.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('seller.store.*') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                <i class="fa-solid fa-store text-sm"></i> Store Setup
            </a>

            <a href="{{ route('seller.products.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('seller.products.*') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                <i class="fa-solid fa-box-open text-sm"></i> Products Catalog
            </a>

            <a href="{{ route('seller.orders.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('seller.orders.*') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                <i class="fa-solid fa-receipt text-sm"></i> Customer Orders
            </a>

            <a href="{{ route('seller.chat.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('seller.chat.*') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                <i class="fa-solid fa-comments text-sm"></i> Buyer Messages
            </a>

            <a href="{{ route('seller.financials.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('seller.financials.*') || request()->routeIs('seller.payouts.*') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                <i class="fa-solid fa-wallet text-sm"></i> Financials & Earnings
            </a>
        </nav>

        <!-- Sidebar Footer Links -->
        <div class="p-4 border-t border-slate-800 space-y-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition-all">
                <i class="fa-solid fa-arrow-left"></i> View Marketplace
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-medium text-rose-400 hover:bg-rose-500/10 transition-all">
                    <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Header -->
        <header class="h-20 bg-slate-900/80 backdrop-blur-xl border-b border-slate-800 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-40">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-400 hover:text-white">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h1 class="font-heading font-bold text-lg text-white">Vendor Management Portal</h1>
            </div>

            <div class="flex items-center gap-3">
                <div class="flex items-center gap-3 bg-slate-950 border border-slate-800 px-3 py-1.5 rounded-full">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-7 h-7 rounded-full object-cover border border-emerald-400">
                    @else
                        <div class="w-7 h-7 rounded-full bg-emerald-500 text-white font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="text-xs font-semibold text-slate-200">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Flash Messages & Page Content -->
        <main class="flex-1 p-4 sm:p-8 space-y-6 overflow-y-auto">

            @if(session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-2xl p-4 text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-sm"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="bg-amber-500/10 border border-amber-500/30 text-amber-400 rounded-2xl p-4 text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-sm"></i> {{ session('warning') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 rounded-2xl p-4 text-xs font-medium space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark"></i> {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>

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
