<header x-data="{ mobileOpen: false, userMenu: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80 shadow-xs">
    <!-- Top Utility Bar -->
    <div class="bg-primary text-slate-200 text-xs hidden sm:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-8 flex items-center justify-between">
            <p class="flex items-center gap-2">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-teal-300"></span>
                Gratis Ongkir Reguler minimal belanja Rp 500.000 • Gunakan kode <strong class="text-white">ARKANA10</strong> untuk diskon 10%
            </p>
            <div class="flex items-center gap-4">
                @auth
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-white font-medium transition">Panel Admin</a>
                    @elseif (Auth::user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}" class="hover:text-white font-medium transition">Seller Center</a>
                        <a href="{{ route('seller.orders.index') }}" class="hover:text-white transition">Pesanan Toko</a>
                    @else
                        <a href="{{ route('orders.index') }}" class="hover:text-white transition">Pesanan Saya</a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="hover:text-white transition">Buka Toko Gratis</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 h-16">
            <!-- Brand Logo -->
            <a href="{{ route('welcome') }}" class="flex items-center gap-2.5 shrink-0">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary text-white font-extrabold text-lg shadow-sm">A</span>
                <div class="leading-none">
                    <span class="text-lg font-extrabold tracking-tight text-primary">Arkana</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-widest text-accent">Marketplace</span>
                </div>
            </a>

            <!-- Desktop Search Bar -->
            <form action="{{ route('search') }}" method="GET" class="hidden md:flex flex-1 max-w-2xl">
                <div class="relative flex w-full">
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari produk, merek, kategori, atau nama toko..."
                           class="w-full rounded-l-xl border border-slate-300 bg-slate-50/70 pl-4 pr-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <button type="submit" aria-label="Cari produk"
                            class="inline-flex items-center gap-1.5 rounded-r-xl bg-primary px-5 text-sm font-semibold text-white hover:bg-primary-700 transition shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                        </svg>
                        <span class="hidden lg:inline">Cari</span>
                    </button>
                </div>
            </form>

            <!-- Action Icons & User Menu -->
            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <!-- Wishlist -->
                    <a href="{{ route('wishlist.index') }}" title="Wishlist"
                       class="relative inline-flex items-center justify-center h-10 w-10 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-primary transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        @if (($navbarWishlistCount ?? 0) > 0)
                            <span class="absolute -top-0.5 -right-0.5 inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">
                                {{ $navbarWishlistCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" title="Keranjang Belanja"
                       class="relative inline-flex items-center justify-center h-10 w-10 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-primary transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span id="navbar-cart-badge"
                              class="{{ ($navbarCartCount ?? 0) > 0 ? '' : 'hidden' }} absolute -top-0.5 -right-0.5 inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-accent px-1 text-[10px] font-bold text-white">
                            {{ $navbarCartCount ?? 0 }}
                        </span>
                    </a>

                    <!-- User Dropdown -->
                    <div class="relative hidden sm:block" @click.away="userMenu = false">
                        <button type="button" @click="userMenu = !userMenu"
                                class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white pl-1.5 pr-3 py-1 hover:border-slate-300 transition">
                            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="h-7 w-7 rounded-lg object-cover">
                            <div class="text-left leading-tight max-w-[110px]">
                                <span class="block text-xs font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</span>
                                <span class="block text-[10px] font-medium uppercase text-slate-400">{{ Auth::user()->role }}</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="userMenu" x-transition
                             class="absolute right-0 mt-2 w-56 rounded-2xl border border-slate-200 bg-white py-2 shadow-xl z-50">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                            </div>

                            <div class="py-1">
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    Dashboard
                                </a>
                                <a href="{{ route('orders.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    Pesanan Saya
                                </a>
                                <a href="{{ route('wishlist.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    Wishlist
                                </a>

                                @if (Auth::user()->isSeller())
                                    <div class="my-1 border-t border-slate-100"></div>
                                    <a href="{{ route('seller.products.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        Kelola Produk
                                    </a>
                                    <a href="{{ route('seller.orders.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        Pesanan Masuk Toko
                                    </a>
                                    <a href="{{ Auth::user()->store ? route('seller.stores.edit', Auth::user()->store) : route('seller.stores.create') }}"
                                       class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        Pengaturan Toko
                                    </a>
                                @endif

                                @if (Auth::user()->isAdmin())
                                    <div class="my-1 border-t border-slate-100"></div>
                                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        Moderasi Produk
                                    </a>
                                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        Kelola Pesanan
                                    </a>
                                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        Kelola Pengguna
                                    </a>
                                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        Kelola Kategori
                                    </a>
                                    <a href="{{ route('admin.vouchers.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        Kelola Voucher
                                    </a>
                                @endif

                                <div class="my-1 border-t border-slate-100"></div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    Profil & Alamat
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex btn-outline py-2 px-4 text-xs">Masuk</a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex btn-primary py-2 px-4 text-xs">Daftar</a>
                @endauth

                <!-- Mobile Menu Toggle -->
                <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Buka menu navigasi"
                        class="md:hidden inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50">
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Sub-Navigation Categories Bar -->
    <div class="hidden md:block border-t border-slate-100 bg-slate-50/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-10 flex items-center justify-between gap-6 text-xs font-medium text-slate-600">
            <nav class="flex items-center gap-5 overflow-x-auto">
                <a href="{{ route('catalog.index') }}"
                   class="whitespace-nowrap hover:text-primary transition {{ request()->routeIs('catalog.index') && !request('category') ? 'text-primary font-bold' : '' }}">
                    Semua Produk
                </a>
                @foreach ($navbarCategories ?? [] as $cat)
                    <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}"
                       class="whitespace-nowrap hover:text-primary transition {{ request('category') === $cat->slug ? 'text-primary font-bold' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </nav>
            <div class="flex items-center gap-4 shrink-0">
                <a href="{{ route('catalog.index', ['sort' => 'popular']) }}" class="text-accent hover:text-accent-hover font-semibold transition">
                    Terlaris
                </a>
                <a href="{{ route('catalog.index', ['sort' => 'latest']) }}" class="hover:text-primary transition">
                    Terbaru
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile Responsive Drawer -->
    <div x-show="mobileOpen" x-transition class="md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-4">
        <form action="{{ route('search') }}" method="GET" class="flex">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk atau toko..."
                   class="w-full rounded-l-xl border border-slate-300 px-3 py-2 text-sm focus:border-primary focus:outline-none">
            <button type="submit" class="rounded-r-xl bg-primary px-4 text-sm font-semibold text-white">Cari</button>
        </form>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('catalog.index') }}" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-700">Semua</a>
            @foreach ($navbarCategories ?? [] as $cat)
                <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-700">{{ $cat->name }}</a>
            @endforeach
        </div>

        <div class="pt-3 border-t border-slate-100 space-y-2 text-sm">
            @guest
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="btn-outline w-full text-center">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary w-full text-center">Daftar</a>
                </div>
            @else
                <a href="{{ route('dashboard') }}" class="block py-1.5 font-medium text-slate-700">Dashboard ({{ Auth::user()->role }})</a>
                <a href="{{ route('orders.index') }}" class="block py-1.5 text-slate-700">Pesanan Saya</a>
                <a href="{{ route('profile.edit') }}" class="block py-1.5 text-slate-700">Profil & Alamat</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left py-1.5 font-semibold text-rose-600">Keluar</button>
                </form>
            @endguest
        </div>
    </div>
</header>
