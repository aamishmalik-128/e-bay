<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Prevent Browser Back-Button Cache of Stale Form Pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>{{ config('app.name', 'eBay') }} — Premier Multi-Vendor Marketplace</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            400: '#38bdf8',
                            500: '#0284c7',
                            600: '#0284c7',
                            700: '#0369a1',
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
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Outfit', sans-serif;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col antialiased" x-data="{ mobileMenu: false }">

    <!-- Top Announcement Bar -->
    <div class="bg-slate-900 border-b border-slate-800/80 py-2 text-xs text-slate-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="bg-rose-500/20 text-rose-400 border border-rose-500/30 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">
                    <i class="fa-solid fa-bolt me-1"></i> Live
                </span>
                <span>Summer Savings: Up to 60% off verified vendor products.</span>
                <a href="#deals" class="text-sky-400 hover:text-sky-300 font-semibold underline ms-1">Explore Deals &rarr;</a>
            </div>
            <div class="hidden md:flex items-center gap-6">
                <span><i class="fa-solid fa-shield-check text-emerald-400 me-1"></i> eBay Money Back Guarantee</span>
                <span><i class="fa-solid fa-truck-fast text-sky-400 me-1"></i> Express Shipping</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="sticky top-0 z-50 bg-slate-950/90 backdrop-blur-xl border-b border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-20 gap-4">
                
                <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-2 group">
                    <span class="font-heading font-black text-3xl tracking-tight text-white">
                        eBay<span class="text-sky-400">.</span>
                    </span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider bg-sky-500/10 text-sky-400 border border-sky-500/20 px-2 py-0.5 rounded-full">
                        Vendors
                    </span>
                </a>

                <!-- Desktop Search Bar -->
                <div class="hidden md:flex flex-1 max-w-2xl mx-4">
                    <form action="{{ route('catalog.index') }}" method="GET" class="w-full relative">
                        <div class="relative flex items-center">
                            <i class="fa-solid fa-magnifying-glass text-slate-500 absolute left-4"></i>
                            <input type="text" name="search" placeholder="Search electronics, sneakers, collectibles, motors..." 
                                   class="w-full bg-slate-900/90 border border-slate-800 text-slate-100 text-sm rounded-full pl-11 pr-28 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-500">
                            <button type="submit" class="absolute right-1.5 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-semibold text-xs px-5 py-2 rounded-full transition-all shadow-lg shadow-sky-500/20">
                                Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right Action Nav -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('wishlist.index') }}" class="w-10 h-10 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300 hover:text-rose-400 hover:border-rose-500/40 transition-all relative" title="Wishlist">
                        <i class="fa-regular fa-heart"></i>
                    </a>
                    <a href="{{ route('cart.index') }}" class="w-10 h-10 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300 hover:text-sky-400 hover:border-sky-500/40 transition-all relative me-2" title="Cart">
                        <i class="fa-solid fa-cart-shopping"></i>
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="absolute -top-1 -right-1 bg-emerald-500 text-slate-950 font-black text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ count(session('cart')) }}</span>
                        @endif
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-300 hover:text-white border border-slate-800 hover:border-slate-700 bg-slate-900/60 px-4 py-2 rounded-xl transition-all">Sign In</a>
                        <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 px-5 py-2 rounded-xl transition-all shadow-lg shadow-sky-500/20">Register</a>
                    @else
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 bg-slate-900 border border-slate-800 rounded-full px-3 py-1.5 hover:border-slate-700 transition-all">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-7 h-7 rounded-full object-cover border border-sky-400">
                                @else
                                    <div class="w-7 h-7 rounded-full bg-sky-500 text-white font-bold text-xs flex items-center justify-center">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <span class="text-xs font-semibold text-slate-200">{{ Auth::user()->name }}</span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-500"></i>
                            </button>

                            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-56 bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl p-2 z-50">
                                <div class="px-3 py-2 border-b border-slate-800 mb-1 flex items-center gap-2.5">
                                    @if(Auth::user()->avatar)
                                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full object-cover border border-sky-400 shrink-0">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-sky-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="overflow-hidden">
                                        <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</p>
                                    </div>
                                </div>

                                <a href="{{ route('buyer.orders.index') }}" class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-800 rounded-xl transition-all">
                                    <i class="fa-solid fa-box text-sky-400"></i> My Orders History
                                </a>
                                <a href="{{ route('wishlist.index') }}" class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-800 rounded-xl transition-all">
                                    <i class="fa-solid fa-heart text-rose-400"></i> Saved Wishlist
                                </a>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3 py-2 text-xs font-medium text-slate-300 hover:bg-slate-800 rounded-xl transition-all">
                                    <i class="fa-solid fa-user text-slate-400"></i> Account Settings
                                </a>

                                @if(isset(Auth::user()->role) && Auth::user()->role === 'Super Admin')
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-rose-400 hover:bg-slate-800 rounded-xl transition-all">
                                        <i class="fa-solid fa-gauge-high"></i> Admin Control Panel
                                    </a>
                                @elseif(isset(Auth::user()->role) && Auth::user()->role === 'Seller')
                                    <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-emerald-400 hover:bg-slate-800 rounded-xl transition-all">
                                        <i class="fa-solid fa-store"></i> Vendor Dashboard
                                    </a>
                                @elseif(isset(Auth::user()->role) && Auth::user()->role === 'Delivery Guy')
                                    <a href="{{ route('rider.dashboard') }}" class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-amber-400 hover:bg-slate-800 rounded-xl transition-all">
                                        <i class="fa-solid fa-motorcycle"></i> Rider Portal
                                    </a>
                                @endif
                                <div class="border-t border-slate-800 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-xs font-semibold text-rose-400 hover:bg-rose-500/10 rounded-xl transition-all">
                                        <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenu = !mobileMenu" class="md:hidden w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300">
                    <i class="fa-solid fa-bars" x-show="!mobileMenu"></i>
                    <i class="fa-solid fa-xmark" x-show="mobileMenu"></i>
                </button>

            </div>

            <!-- Mobile Menu Dropdown -->
            <div x-show="mobileMenu" x-transition class="md:hidden pb-6 pt-2 border-t border-slate-800">
                <form action="{{ route('catalog.index') }}" method="GET" class="mb-4">
                    <div class="relative flex items-center">
                        <input type="text" name="search" placeholder="Search products..." 
                               class="w-full bg-slate-900 border border-slate-800 text-slate-100 text-sm rounded-xl pl-4 pr-10 py-2.5">
                        <button type="submit" class="absolute right-3 text-sky-400"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                </form>
                <div class="flex flex-col gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="text-center font-semibold text-slate-300 border border-slate-800 bg-slate-900 py-2.5 rounded-xl">Sign In</a>
                        <a href="{{ route('register') }}" class="text-center font-semibold text-white bg-sky-500 py-2.5 rounded-xl">Register</a>
                    @else
                        <a href="{{ route('buyer.orders.index') }}" class="text-sm font-semibold text-slate-300 bg-slate-900 p-3 rounded-xl flex items-center gap-2">
                            <i class="fa-solid fa-box text-sky-400"></i> My Orders History
                        </a>
                        <a href="{{ route('wishlist.index') }}" class="text-sm font-semibold text-slate-300 bg-slate-900 p-3 rounded-xl flex items-center gap-2">
                            <i class="fa-solid fa-heart text-rose-400"></i> Saved Wishlist
                        </a>
                        <a href="{{ route('cart.index') }}" class="text-sm font-semibold text-slate-300 bg-slate-900 p-3 rounded-xl flex items-center gap-2">
                            <i class="fa-solid fa-cart-shopping text-emerald-400"></i> Cart ({{ session('cart') ? count(session('cart')) : 0 }})
                        </a>
                        <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-slate-300 bg-slate-900 p-3 rounded-xl flex items-center gap-2">
                            <i class="fa-solid fa-user text-slate-400"></i> Account Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left text-sm font-semibold text-rose-400 bg-slate-900 p-3 rounded-xl flex items-center gap-2">
                                <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    <!-- Scrollable Category Bar -->
    <div class="bg-slate-900/60 border-b border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center gap-2 overflow-x-auto py-2.5 no-scrollbar text-xs font-medium">
                <a href="{{ route('catalog.index') }}" class="whitespace-nowrap px-4 py-1.5 rounded-full {{ !request('category') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} flex items-center gap-1.5 font-semibold">
                    <i class="fa-solid fa-border-all"></i> All Products
                </a>
                <a href="{{ route('catalog.index', ['category' => 'Electronics']) }}" class="whitespace-nowrap px-4 py-1.5 rounded-full {{ request('category') == 'Electronics' ? 'bg-sky-500/10 text-sky-400 border border-sky-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} transition-all">Electronics</a>
                <a href="{{ route('catalog.index', ['category' => 'Fashion']) }}" class="whitespace-nowrap px-4 py-1.5 rounded-full {{ request('category') == 'Fashion' ? 'bg-sky-500/10 text-sky-400 border border-sky-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} transition-all">Fashion & Wear</a>
                <a href="{{ route('catalog.index', ['category' => 'Kids']) }}" class="whitespace-nowrap px-4 py-1.5 rounded-full {{ request('category') == 'Kids' ? 'bg-sky-500/10 text-sky-400 border border-sky-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} transition-all">Kids & Toys</a>
                <a href="{{ route('catalog.index', ['category' => 'Motors']) }}" class="whitespace-nowrap px-4 py-1.5 rounded-full {{ request('category') == 'Motors' ? 'bg-sky-500/10 text-sky-400 border border-sky-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} transition-all">Motors & Parts</a>
                <a href="{{ route('catalog.index', ['category' => 'Collectibles']) }}" class="whitespace-nowrap px-4 py-1.5 rounded-full {{ request('category') == 'Collectibles' ? 'bg-sky-500/10 text-sky-400 border border-sky-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} transition-all">Collectibles</a>
                <a href="{{ route('catalog.index', ['category' => 'Home']) }}" class="whitespace-nowrap px-4 py-1.5 rounded-full {{ request('category') == 'Home' ? 'bg-sky-500/10 text-sky-400 border border-sky-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} transition-all">Home & Garden</a>
            </div>
        </div>
    </div>

    <!-- Main View Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6">

        @if(session('success'))
            <div class="mt-6 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-2xl p-4 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-sm"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="mt-6 bg-amber-500/10 border border-amber-500/30 text-amber-400 rounded-2xl p-4 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-sm"></i> {{ session('warning') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 bg-rose-500/10 border border-rose-500/30 text-rose-400 rounded-2xl p-4 text-xs font-medium space-y-1">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-900 mt-20 text-slate-400 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div>
                    <a href="{{ url('/') }}" class="font-heading font-black text-2xl text-white tracking-tight mb-3 block">
                        eBay<span class="text-sky-400">.</span>
                    </a>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        The trusted multi-vendor marketplace connecting verified independent sellers with buyers worldwide. 100% eBay Money Back Guarantee.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-white text-sm mb-4">Shop Categories</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#deals" class="hover:text-sky-400 transition-all">Daily Flash Deals</a></li>
                        <li><a href="#categories" class="hover:text-sky-400 transition-all">Tech & Electronics</a></li>
                        <li><a href="#categories" class="hover:text-sky-400 transition-all">Sneakers & Fashion</a></li>
                        <li><a href="#categories" class="hover:text-sky-400 transition-all">Luxury Timepieces</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white text-sm mb-4">Sell on eBay</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('register') }}" class="hover:text-sky-400 transition-all">Create Vendor Account</a></li>
                        <li><a href="#" class="hover:text-sky-400 transition-all">Seller Hub & Analytics</a></li>
                        <li><a href="#" class="hover:text-sky-400 transition-all">Rider Delivery Network</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white text-sm mb-4">Newsletter</h4>
                    <p class="text-xs text-slate-400 mb-3">Subscribe for instant deal alerts & product releases.</p>
                    <div class="flex gap-2">
                        <input type="email" placeholder="Enter your email" class="bg-slate-900 border border-slate-800 text-xs rounded-xl px-3 py-2 w-full text-white focus:outline-none focus:border-sky-500">
                        <button class="bg-sky-500 hover:bg-sky-400 text-white font-semibold text-xs px-4 py-2 rounded-xl transition-all whitespace-nowrap">Join</button>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-900 pt-6 flex flex-col md:flex-row justify-between items-center text-xs text-slate-400 gap-4">
                <p>&copy; {{ date('Y') }} eBay Multi-Vendor Store Inc. Built with Tailwind CSS.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white">Privacy Policy</a>
                    <a href="#" class="hover:text-white">Terms of Use</a>
                    <a href="#" class="hover:text-white">Security Center</a>
                </div>
            </div>
        </div>
    <!-- Floating Robot Assistant Support Widget -->
    <div x-data="{ open: false, messages: ['Hello! I am your platform mascot assistant. Need help with orders, seller registration, or live tracking?'], inputMsg: '' }" 
         class="fixed bottom-6 right-6 z-50">
        
        <!-- Chat Modal Window -->
        <div x-show="open" x-transition 
             class="bg-slate-900 border border-slate-800 p-5 rounded-3xl shadow-2xl mb-4 w-80 space-y-4">
            
            <!-- Header -->
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-2xl bg-sky-500/10 text-sky-400 border border-sky-500/20 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-robot"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-sm text-white">RoboAssist AI</h4>
                        <span class="text-[10px] text-emerald-400 font-semibold flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Online
                        </span>
                    </div>
                </div>
                <button @click="open = false" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Chat Messages Container -->
            <div class="space-y-3 max-h-60 overflow-y-auto no-scrollbar text-xs">
                <template x-for="(msg, idx) in messages" :key="idx">
                    <div class="bg-slate-950 border border-slate-800 p-3 rounded-2xl text-slate-300 leading-relaxed" x-text="msg"></div>
                </template>
            </div>

            <!-- Input Box -->
            <form @submit.prevent="if(inputMsg.trim()){ messages.push('You: ' + inputMsg); messages.push('RoboAssist: Thanks for your query! Our support team and live tracking system are active.'); inputMsg = ''; }">
                <div class="relative flex items-center">
                    <input type="text" x-model="inputMsg" placeholder="Ask a question..." 
                           class="w-full bg-slate-950 border border-slate-800 text-white text-xs rounded-xl pl-3 pr-10 py-2.5 focus:outline-none focus:border-sky-500">
                    <button type="submit" class="absolute right-2 text-sky-400 hover:text-sky-300 p-1">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Floating Launcher Button -->
        <button @click="open = !open" 
                class="w-14 h-14 rounded-full bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white shadow-2xl shadow-sky-500/30 flex items-center justify-center transition-all hover:scale-105 active:scale-95 border border-sky-400/30">
            <i class="fa-solid fa-robot text-2xl"></i>
        </button>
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