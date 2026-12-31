<x-app-layout title="Wishlist Saya">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Wishlist Saya</h1>
                <p class="text-sm text-slate-500 mt-0.5">{{ $wishlists->count() }} produk yang Anda simpan untuk dibeli nanti</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="btn-outline text-xs">Jelajahi Produk</a>
        </div>

        @if ($wishlists->isEmpty())
            <div class="card-surface p-14 text-center">
                <svg class="w-14 h-14 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                <h2 class="mt-4 text-lg font-bold text-slate-800">Wishlist Anda masih kosong</h2>
                <p class="mt-1 text-sm text-slate-500">Klik ikon hati pada produk favorit untuk menyimpannya di sini.</p>
                <a href="{{ route('catalog.index') }}" class="btn-primary mt-5">Cari Produk</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($wishlists as $wishlist)
                    <x-product-card :product="$wishlist->product" :wishlistIds="$wishlists->pluck('product_id')->all()" />
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
