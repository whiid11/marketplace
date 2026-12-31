<x-app-layout title="Belanja Online Aman & Terpercaya">
    <!-- Hero Banner -->
    <section class="relative overflow-hidden bg-primary-800">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero-marketplace.jpg') }}" alt="Arkana Marketplace"
                 class="w-full h-full object-cover object-right opacity-90">
            <div class="absolute inset-0 bg-gradient-to-r from-primary-800 via-primary-800/85 to-primary-800/20"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="max-w-xl">
                <p class="text-xs font-bold uppercase tracking-widest text-teal-300 mb-3">
                    Arkana Marketplace Indonesia
                </p>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight leading-[1.12]">
                    Belanja Produk Pilihan dari Toko Terpercaya
                </h1>
                <p class="mt-4 text-sm sm:text-base text-slate-200 leading-relaxed">
                    Temukan elektronik bergaransi resmi, fashion modern, hingga perlengkapan olahraga terbaik. Pembayaran aman, gratis ongkir, dan ulasan pembeli terverifikasi.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('catalog.index') }}" class="btn-accent px-6 py-3 text-sm">
                        Mulai Belanja
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 backdrop-blur px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                            Buka Toko Gratis
                        </a>
                    @else
                        <a href="{{ route('catalog.index', ['sort' => 'popular']) }}" class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 backdrop-blur px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                            Lihat Terlaris
                        </a>
                    @endguest
                </div>

                <!-- Trust Highlights -->
                <div class="mt-10 grid grid-cols-3 gap-4 pt-6 border-t border-white/15 text-xs text-slate-200">
                    <div>
                        <p class="font-bold text-white text-base">100%</p>
                        <p class="text-slate-300">Produk Terkurasi</p>
                    </div>
                    <div>
                        <p class="font-bold text-white text-base">Gratis Ongkir</p>
                        <p class="text-slate-300">Min. Rp 500rb</p>
                    </div>
                    <div>
                        <p class="font-bold text-white text-base">Multi-Bayar</p>
                        <p class="text-slate-300">VA, QRIS, COD</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14 py-12">
        <!-- Category Grid -->
        @if ($categories->isNotEmpty())
            <section>
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Jelajahi Kategori</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Temukan kebutuhan harian hingga gadget favorit Anda</p>
                    </div>
                    <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-primary hover:text-accent transition">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    @foreach ($categories as $category)
                        <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                           class="group card-surface p-4 flex flex-col items-center text-center transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-50 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                                <x-category-icon :icon="$category->icon" class="w-6 h-6" />
                            </div>
                            <h3 class="mt-3 text-sm font-bold text-slate-800 group-hover:text-primary">{{ $category->name }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $category->products_count }} produk</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Active Promo Vouchers -->
        @if ($activeVouchers->isNotEmpty())
            <section class="rounded-2xl bg-primary-50 border border-primary-100 p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-primary">Promo & Voucher Aktif</h2>
                        <p class="text-xs text-slate-600">Salin kode promo dan gunakan saat checkout untuk hemat lebih banyak</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($activeVouchers as $voucher)
                        <div x-data="{ copied: false }" class="bg-white rounded-xl border border-slate-200 p-4 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-bold uppercase tracking-wider text-accent">{{ $voucher->code }}</p>
                                <p class="text-sm font-bold text-slate-800 truncate mt-0.5">{{ $voucher->name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Min. belanja {{ \App\Support\Money::format($voucher->min_purchase) }}
                                </p>
                            </div>
                            <button type="button"
                                    @click="navigator.clipboard?.writeText('{{ $voucher->code }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="shrink-0 rounded-lg border border-primary/30 bg-primary-50 px-3 py-1.5 text-xs font-bold text-primary hover:bg-primary hover:text-white transition">
                                <span x-show="!copied">Salin</span>
                                <span x-show="copied" x-cloak>Tersalin!</span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Featured / Best Seller Products -->
        @if ($bestSellers->isNotEmpty())
            <section>
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Produk Terlaris</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Paling diminati oleh pembeli Arkana Marketplace</p>
                    </div>
                    <a href="{{ route('catalog.index', ['sort' => 'popular']) }}" class="text-sm font-semibold text-primary hover:text-accent transition">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($bestSellers as $product)
                        <x-product-card :product="$product" :wishlistIds="$wishlistIds" />
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Featured Official Stores -->
        @if ($featuredStores->isNotEmpty())
            <section>
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Toko Pilihan</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Belanja langsung dari toko resmi dan penjual terpercaya</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($featuredStores as $store)
                        <a href="{{ route('stores.public', $store) }}"
                           class="card-surface p-5 flex items-start gap-4 hover:border-primary/40 hover:shadow-md transition">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary text-white font-bold text-lg overflow-hidden">
                                @if ($store->logo_url)
                                    <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($store->name, 0, 1)) }}
                                @endif
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-slate-900 truncate">{{ $store->name }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $store->city ?? 'Indonesia' }}</p>
                                <p class="text-xs font-semibold text-accent mt-2">{{ $store->products_count }} Produk Aktif &rarr;</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Latest Products -->
        @if ($latestProducts->isNotEmpty())
            <section>
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Baru Ditambahkan</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Koleksi terbaru yang baru saja lolos kurasi</p>
                    </div>
                    <a href="{{ route('catalog.index', ['sort' => 'latest']) }}" class="text-sm font-semibold text-primary hover:text-accent transition">
                        Jelajahi Katalog &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($latestProducts as $product)
                        <x-product-card :product="$product" :wishlistIds="$wishlistIds" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
