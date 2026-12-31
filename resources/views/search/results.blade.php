<x-app-layout :title="$query ? 'Hasil Pencarian: '.$query : 'Cari Produk'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">
                    @if ($query)
                        Hasil Pencarian: <span class="text-primary">"{{ $query }}"</span>
                    @else
                        Pencarian Produk
                    @endif
                </h1>
                <p class="text-sm text-slate-500 mt-1">Ditemukan {{ $products->total() }} produk sesuai pencarian Anda</p>
            </div>

            <form method="GET" action="{{ route('search') }}" class="flex flex-wrap items-center gap-2.5">
                <input type="hidden" name="q" value="{{ $query }}">
                <select name="category" onchange="this.form.submit()" class="input-field py-2 w-44">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="sort" onchange="this.form.submit()" class="input-field py-2 w-44">
                    <option value="relevance" @selected($sort === 'relevance')>Paling Relevan</option>
                    <option value="popular" @selected($sort === 'popular')>Terlaris</option>
                    <option value="rating" @selected($sort === 'rating')>Rating Tertinggi</option>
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
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="card-surface p-12 text-center">
                <h2 class="text-lg font-bold text-slate-800">Tidak ada produk yang cocok</h2>
                <p class="mt-1 text-sm text-slate-500">Coba kata kunci yang lebih umum atau jelajahi katalog lengkap kami.</p>
                <a href="{{ route('catalog.index') }}" class="btn-primary mt-5">Jelajahi Katalog</a>
            </div>
        @endif
    </div>
</x-app-layout>
