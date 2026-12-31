@props(['product', 'wishlistIds' => []])

@php
    $avgRating = round((float) ($product->reviews_avg_rating ?? 0), 1);
    $reviewsCount = (int) ($product->reviews_count ?? 0);
    $isWishlisted = in_array($product->id, $wishlistIds, true);
    $outOfStock = $product->quantity <= 0;
@endphp

<article class="group card-surface overflow-hidden flex flex-col transition-all duration-200 hover:-translate-y-1 hover:shadow-md hover:border-slate-300/90">
    <!-- Product Image -->
    <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
        <a href="{{ route('catalog.show', $product) }}" class="block w-full h-full">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105 {{ $outOfStock ? 'opacity-60 grayscale' : '' }}">
        </a>

        <!-- Category / Stock Badges -->
        <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5">
            <span class="rounded-lg bg-white/90 backdrop-blur px-2 py-0.5 text-[11px] font-semibold text-primary shadow-xs">
                {{ $product->category_name }}
            </span>
            @if ($outOfStock)
                <span class="rounded-lg bg-rose-600 px-2 py-0.5 text-[11px] font-semibold text-white">Habis</span>
            @elseif ($product->quantity <= 5)
                <span class="rounded-lg bg-amber-500 px-2 py-0.5 text-[11px] font-semibold text-white">Sisa {{ $product->quantity }}</span>
            @endif
        </div>

        <!-- Wishlist Button -->
        @auth
            <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="absolute top-2.5 right-2.5">
                @csrf
                <button type="submit" aria-label="Simpan ke Wishlist"
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-white/90 backdrop-blur shadow-sm transition hover:scale-110 {{ $isWishlisted ? 'text-rose-500' : 'text-slate-400 hover:text-rose-500' }}">
                    <svg class="w-4 h-4" fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>
            </form>
        @endauth
    </div>

    <!-- Product Details -->
    <div class="p-4 flex flex-col flex-1">
        @if ($product->store)
            <a href="{{ route('stores.public', $product->store) }}"
               class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-primary transition mb-1 truncate">
                <svg class="w-3.5 h-3.5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l1-5h16l1 5M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-6h6v6"/>
                </svg>
                <span class="truncate">{{ $product->store->name }}</span>
            </a>
        @endif

        <a href="{{ route('catalog.show', $product) }}" class="text-sm font-semibold text-slate-800 hover:text-primary line-clamp-2 min-h-[2.5rem] leading-snug">
            {{ $product->name }}
        </a>

        <!-- Rating & Sold Count -->
        <div class="mt-2 flex items-center gap-2 text-xs text-slate-500">
            <span class="inline-flex items-center gap-1 font-semibold text-slate-700">
                <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                {{ $reviewsCount > 0 ? number_format($avgRating, 1) : 'Baru' }}
            </span>
            @if ($reviewsCount > 0)
                <span>({{ $reviewsCount }})</span>
            @endif
            @if ($product->sold_count > 0)
                <span class="text-slate-300">•</span>
                <span>Terjual {{ $product->sold_count }}</span>
            @endif
        </div>

        <!-- Price & CTA -->
        <div class="mt-auto pt-3 flex items-center justify-between gap-2 border-t border-slate-100">
            <p class="text-base font-extrabold text-primary tracking-tight">
                {{ $product->formatted_price }}
            </p>

            @if (! $outOfStock)
                @auth
                    @if ($product->seller_id !== Auth::id())
                        <form action="{{ route('cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" title="Tambah ke Keranjang"
                                    class="inline-flex items-center justify-center h-9 w-9 rounded-xl bg-primary-50 text-primary hover:bg-primary hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" title="Masuk untuk membeli"
                       class="inline-flex items-center justify-center h-9 w-9 rounded-xl bg-primary-50 text-primary hover:bg-primary hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </a>
                @endauth
            @endif
        </div>
    </div>
</article>
