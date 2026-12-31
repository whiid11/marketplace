<x-app-layout :title="$product->name" :description="\Illuminate\Support\Str::limit($product->description, 150)">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6 flex-wrap">
            <a href="{{ route('welcome') }}" class="hover:text-primary">Beranda</a>
            <span>/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-primary">Katalog</a>
            @if ($product->categoryModel)
                <span>/</span>
                <a href="{{ route('catalog.index', ['category' => $product->categoryModel->slug]) }}" class="hover:text-primary">
                    {{ $product->categoryModel->name }}
                </a>
            @endif
            <span>/</span>
            <span class="text-slate-700 font-medium truncate max-w-xs">{{ $product->name }}</span>
        </nav>

        @if (! $product->isApproved())
            <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <strong>Pratinjau Produk:</strong> Status produk ini saat ini <strong>{{ $product->statusEnum()->label() }}</strong> dan belum tayang ke publik.
            </div>
        @endif

        <!-- Main Product Card -->
        <div class="card-surface overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <!-- Left: Image -->
                <div class="lg:col-span-5 bg-slate-100 p-6 flex items-center justify-center">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                         class="w-full max-h-[440px] object-contain rounded-xl bg-white shadow-xs">
                </div>

                <!-- Right: Details & Purchase -->
                <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col">
                    <div class="flex items-center justify-between gap-4">
                        <span class="inline-flex items-center rounded-lg bg-primary-50 px-2.5 py-1 text-xs font-semibold text-primary">
                            {{ $product->category_name }}
                        </span>

                        @auth
                            <form action="{{ route('wishlist.toggle', $product) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-1.5 text-xs font-semibold transition {{ $isWishlisted ? 'border-rose-200 bg-rose-50 text-rose-600' : 'border-slate-200 text-slate-600 hover:border-rose-200 hover:text-rose-600' }}">
                                    <svg class="w-4 h-4" fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                    {{ $isWishlisted ? 'Tersimpan' : 'Wishlist' }}
                                </button>
                            </form>
                        @endauth
                    </div>

                    <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-snug">
                        {{ $product->name }}
                    </h1>

                    <!-- Rating & Sold Summary -->
                    <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-slate-600">
                        <div class="inline-flex items-center gap-1 font-bold text-slate-800">
                            <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <span>{{ $reviewsCount > 0 ? number_format($averageRating, 1) : 'Belum ada rating' }}</span>
                        </div>
                        <span class="text-slate-300">|</span>
                        <a href="#ulasan" class="hover:text-primary">{{ $reviewsCount }} Ulasan</a>
                        <span class="text-slate-300">|</span>
                        <span>Terjual <strong>{{ $product->sold_count }}</strong></span>
                    </div>

                    <!-- Price Box -->
                    <div class="mt-5 rounded-2xl bg-slate-50 border border-slate-200/80 p-4 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-slate-500">Harga</p>
                            <p class="text-3xl font-extrabold text-primary tracking-tight">{{ $product->formatted_price }}</p>
                        </div>
                        <div class="text-right">
                            @if ($product->quantity > 0)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Stok: {{ $product->quantity }} unit
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-rose-100 px-3 py-1 text-xs font-bold text-rose-800">
                                    Stok Habis
                                </span>
                            @endif
                            <p class="text-xs text-slate-400 mt-1">Berat: {{ number_format($product->weight_grams) }} gram</p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mt-5">
                        <h2 class="text-sm font-bold text-slate-900 mb-1.5">Deskripsi Produk</h2>
                        <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                    </div>

                    <!-- Purchase Form -->
                    @if ($product->isApproved() && $product->quantity > 0)
                        @auth
                            @if ($product->seller_id === Auth::id())
                                <div class="mt-6 rounded-xl bg-slate-100 p-4 text-sm text-slate-600 flex items-center justify-between">
                                    <span>Ini adalah produk dari toko Anda sendiri.</span>
                                    <a href="{{ route('seller.products.edit', $product) }}" class="btn-outline py-1.5 text-xs">Edit Produk</a>
                                </div>
                            @else
                                <form action="{{ route('cart.store') }}" method="POST"
                                      x-data="{ qty: 1, max: {{ $product->quantity }} }" class="mt-6 pt-5 border-t border-slate-100 space-y-4">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                    <div class="flex items-center gap-4">
                                        <span class="text-sm font-semibold text-slate-700">Jumlah:</span>
                                        <div class="inline-flex items-center rounded-xl border border-slate-300 bg-white">
                                            <button type="button" @click="qty = Math.max(1, qty - 1)" class="px-3.5 py-2 text-slate-600 hover:bg-slate-50 rounded-l-xl font-bold">&minus;</button>
                                            <input type="number" name="quantity" x-model.number="qty" min="1" max="{{ $product->quantity }}"
                                                   class="w-16 border-0 text-center text-sm font-bold text-slate-800 focus:ring-0">
                                            <button type="button" @click="qty = Math.min(max, qty + 1)" class="px-3.5 py-2 text-slate-600 hover:bg-slate-50 rounded-r-xl font-bold">&plus;</button>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <button type="submit" class="btn-primary py-3">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                            Tambah ke Keranjang
                                        </button>
                                        <button type="submit" name="buy_now" value="1" class="btn-accent py-3">
                                            Beli Langsung
                                        </button>
                                    </div>
                                </form>
                            @endif
                        @else
                            <div class="mt-6 pt-5 border-t border-slate-100">
                                <a href="{{ route('login') }}" class="btn-primary w-full py-3">
                                    Masuk untuk Membeli Produk Ini
                                </a>
                            </div>
                        @endauth
                    @endif

                    <!-- Store Card -->
                    @if ($product->store)
                        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary text-white font-bold text-lg overflow-hidden">
                                    @if ($product->store->logo_url)
                                        <img src="{{ $product->store->logo_url }}" alt="{{ $product->store->name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr($product->store->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $product->store->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $product->store->city ?? 'Indonesia' }}</p>
                                </div>
                            </div>
                            <a href="{{ route('stores.public', $product->store) }}" class="btn-outline py-2 px-4 text-xs shrink-0">
                                Kunjungi Toko
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <section id="ulasan" class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Rating Summary -->
            <div class="lg:col-span-4">
                <div class="card-surface p-6 sticky top-24">
                    <h2 class="text-lg font-bold text-slate-900">Ulasan Pembeli</h2>
                    <div class="mt-4 flex items-center gap-4">
                        <div class="text-4xl font-extrabold text-primary">{{ number_format($averageRating, 1) }}</div>
                        <div>
                            <div class="flex items-center gap-0.5 text-amber-400">
                                @for ($s = 1; $s <= 5; $s++)
                                    <svg class="w-4 h-4 {{ $s <= round($averageRating) ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Berdasarkan {{ $reviewsCount }} ulasan terverifikasi</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-2">
                        @foreach ($ratingBreakdown as $star => $data)
                            <div class="flex items-center gap-2.5 text-xs">
                                <span class="w-8 font-semibold text-slate-600">{{ $star }} ★</span>
                                <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-amber-400" style="width: {{ $data['percent'] }}%"></div>
                                </div>
                                <span class="w-7 text-right text-slate-500">{{ $data['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Review Form & List -->
            <div class="lg:col-span-8 space-y-6">
                @auth
                    @if ($canReview)
                        <div class="card-surface p-6">
                            <h3 class="text-base font-bold text-slate-900">
                                {{ $existingReview ? 'Perbarui Ulasan Anda' : 'Tulis Ulasan Pembeli Terverifikasi' }}
                            </h3>
                            <form action="{{ route('reviews.store', $product) }}" method="POST" class="mt-4 space-y-4">
                                @csrf
                                <div>
                                    <label for="rating" class="block text-xs font-semibold text-slate-600 mb-1.5">Rating</label>
                                    <select name="rating" id="rating" class="input-field max-w-xs" required>
                                        @for ($i = 5; $i >= 1; $i--)
                                            <option value="{{ $i }}" @selected(old('rating', $existingReview?->rating ?? 5) == $i)>
                                                {{ $i }} Bintang
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div>
                                    <label for="comment" class="block text-xs font-semibold text-slate-600 mb-1.5">Komentar</label>
                                    <textarea name="comment" id="comment" rows="3" required
                                              placeholder="Bagikan pengalaman Anda mengenai kualitas produk dan pengiriman..."
                                              class="input-field">{{ old('comment', $existingReview?->comment) }}</textarea>
                                </div>
                                <button type="submit" class="btn-primary">
                                    {{ $existingReview ? 'Simpan Perubahan Ulasan' : 'Kirim Ulasan' }}
                                </button>
                            </form>
                        </div>
                    @elseif ($product->seller_id !== Auth::id())
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-600">
                            Ulasan hanya dapat ditulis setelah Anda membeli dan menyelesaikan pesanan produk ini untuk menjaga keaslian ulasan.
                        </div>
                    @endif
                @else
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-600">
                        <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Masuk</a> untuk menulis ulasan setelah membeli produk ini.
                    </div>
                @endauth

                @forelse ($product->reviews as $review)
                    <div class="card-surface p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}"
                                     class="h-10 w-10 rounded-full object-cover border border-slate-200">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-bold text-slate-900">{{ $review->user->name }}</p>
                                        @if ($review->is_verified_purchase)
                                            <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                                                Pembeli Terverifikasi
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <div class="flex text-amber-400">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                        <span class="text-xs text-slate-400">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>

                            @can('delete', $review)
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-slate-400 hover:text-rose-600 transition">Hapus</button>
                                </form>
                            @endcan
                        </div>
                        <p class="mt-3 text-sm text-slate-700 leading-relaxed">{{ $review->comment }}</p>
                    </div>
                @empty
                    <div class="card-surface p-8 text-center text-sm text-slate-500">
                        Belum ada ulasan untuk produk ini. Jadilah pembeli pertama yang memberikan ulasan!
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Related Products -->
        @if ($relatedProducts->isNotEmpty())
            <section class="mt-14">
                <h2 class="text-xl font-bold text-slate-900 mb-5">Produk Serupa</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($relatedProducts as $rel)
                        <x-product-card :product="$rel" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
