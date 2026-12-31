<x-app-layout :title="$store->name">
    <!-- Store Banner Header -->
    <div class="bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-white text-primary font-extrabold text-3xl shadow-md overflow-hidden">
                        @if ($store->logo_url)
                            <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($store->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $store->name }}</h1>
                            <span class="rounded-full bg-teal-400/20 border border-teal-300/40 px-2.5 py-0.5 text-[11px] font-semibold text-teal-200">
                                Toko Terverifikasi
                            </span>
                        </div>
                        <p class="text-sm text-slate-300 mt-1">{{ $store->city ?? 'Indonesia' }}</p>
                        @if ($store->description)
                            <p class="text-sm text-slate-200 mt-2 max-w-2xl">{{ $store->description }}</p>
                        @endif
                    </div>
                </div>

                <!-- Store Metrics -->
                <div class="grid grid-cols-3 gap-4 bg-white/10 backdrop-blur rounded-2xl p-4 text-center shrink-0">
                    <div class="px-2">
                        <p class="text-xl font-extrabold">{{ $totalProducts }}</p>
                        <p class="text-xs text-slate-300">Produk</p>
                    </div>
                    <div class="px-2 border-x border-white/15">
                        <p class="text-xl font-extrabold">{{ $totalSold }}</p>
                        <p class="text-xs text-slate-300">Terjual</p>
                    </div>
                    <div class="px-2">
                        <p class="text-xl font-extrabold">{{ $avgRating > 0 ? number_format($avgRating, 1) : '—' }}</p>
                        <p class="text-xs text-slate-300">Rating</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between gap-4 mb-6">
            <h2 class="text-lg font-bold text-slate-900">Etalase Produk ({{ $products->total() }})</h2>
            <form method="GET" action="{{ route('stores.public', $store) }}">
                <select name="sort" onchange="this.form.submit()" class="input-field py-2 w-48">
                    <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                    <option value="popular" @selected($sort === 'popular')>Terlaris</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Harga Termurah</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Harga Termahal</option>
                </select>
            </form>
        </div>

        @if ($products->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($products as $product)
                    <x-product-card :product="$product" :wishlistIds="$wishlistIds" />
                @endforeach
            </div>
            <div class="mt-8">{{ $products->links() }}</div>
        @else
            <div class="card-surface p-12 text-center text-sm text-slate-500">
                Toko ini belum memiliki produk yang ditayangkan.
            </div>
        @endif
    </div>
</x-app-layout>
