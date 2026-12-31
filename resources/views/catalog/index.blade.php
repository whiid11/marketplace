<x-app-layout title="Katalog Produk">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Title & Active Filters Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Katalog Produk</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Menampilkan <span class="font-semibold text-slate-700">{{ $products->total() }}</span> produk tersedia
                    @if (request('q'))
                        untuk pencarian "<span class="font-semibold text-primary">{{ request('q') }}</span>"
                    @endif
                </p>
            </div>

            <!-- Sort Form -->
            <form method="GET" action="{{ route('catalog.index') }}" class="flex items-center gap-2.5">
                @foreach (request()->except(['sort', 'page']) as $key => $val)
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endforeach
                <label for="sort" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Urutkan:</label>
                <select id="sort" name="sort" onchange="this.form.submit()" class="input-field py-2 w-56">
                    <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                    <option value="popular" @selected($sort === 'popular')>Terlaris</option>
                    <option value="rating" @selected($sort === 'rating')>Rating Tertinggi</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Harga: Rendah ke Tinggi</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Harga: Tinggi ke Rendah</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Filter Sidebar -->
            <aside class="lg:col-span-1">
                <form method="GET" action="{{ route('catalog.index') }}" class="card-surface p-5 space-y-6 sticky top-24">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h2 class="text-sm font-bold text-slate-900">Filter Produk</h2>
                        @if (request()->hasAny(['q', 'category', 'min_price', 'max_price', 'min_rating', 'in_stock']))
                            <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-rose-600 hover:underline">Reset</a>
                        @endif
                    </div>

                    @if (request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <!-- Keyword -->
                    <div>
                        <label for="filter-q" class="block text-xs font-semibold text-slate-600 mb-1.5">Kata Kunci</label>
                        <input id="filter-q" type="text" name="q" value="{{ request('q') }}" placeholder="Nama produk / toko..." class="input-field">
                    </div>

                    <!-- Categories (instant one-click filter links) -->
                    <div>
                        <p class="text-xs font-semibold text-slate-600 mb-2">Kategori</p>
                        <div class="space-y-1">
                            <a id="filter-category-all"
                               href="{{ route('catalog.index', request()->except(['category', 'page'])) }}"
                               class="flex items-center justify-between rounded-xl px-3 py-2 text-sm transition {{ !request('category') ? 'bg-primary text-white font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                                <span>Semua Kategori</span>
                            </a>
                            @foreach ($categories as $cat)
                                @php $isActiveCat = request('category') === $cat->slug; @endphp
                                <a id="filter-category-{{ $cat->slug }}"
                                   href="{{ route('catalog.index', array_merge(request()->except(['page']), ['category' => $cat->slug])) }}"
                                   class="flex items-center justify-between rounded-xl px-3 py-2 text-sm transition {{ $isActiveCat ? 'bg-primary text-white font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                                    <span>{{ $cat->name }}</span>
                                    <span class="text-xs {{ $isActiveCat ? 'text-white/80' : 'text-slate-400' }}">{{ $cat->products_count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <p class="text-xs font-semibold text-slate-600 mb-2">Rentang Harga (Rp)</p>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" min="0" placeholder="Min" class="input-field text-xs">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" min="0" placeholder="Maks" class="input-field text-xs">
                        </div>
                    </div>

                    <!-- Minimum Rating -->
                    <div>
                        <label for="min_rating" class="block text-xs font-semibold text-slate-600 mb-1.5">Rating Minimum</label>
                        <select id="min_rating" name="min_rating" class="input-field text-xs">
                            <option value="">Semua Rating</option>
                            <option value="4" @selected(request('min_rating') == '4')>4 Bintang ke atas</option>
                            <option value="3" @selected(request('min_rating') == '3')>3 Bintang ke atas</option>
                        </select>
                    </div>

                    <!-- Stock Only -->
                    <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded text-primary focus:ring-primary">
                        Hanya tampilkan stok tersedia
                    </label>

                    <button type="submit" class="btn-primary w-full">Terapkan Filter</button>
                </form>
            </aside>

            <!-- Product Grid -->
            <div class="lg:col-span-3">
                @if ($products->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" :wishlistIds="$wishlistIds" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="card-surface p-12 text-center">
                        <svg class="w-12 h-12 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                        </svg>
                        <h3 class="mt-4 text-lg font-bold text-slate-800">Produk tidak ditemukan</h3>
                        <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci pencarian atau reset filter untuk melihat produk lainnya.</p>
                        <a href="{{ route('catalog.index') }}" class="btn-primary mt-5">Lihat Semua Produk</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
