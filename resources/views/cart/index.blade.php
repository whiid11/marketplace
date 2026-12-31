<x-app-layout title="Keranjang Belanja">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Keranjang Belanja</h1>
                <p class="text-sm text-slate-500 mt-0.5">{{ $total_quantity }} item tersimpan di keranjang Anda</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-primary hover:underline">&larr; Lanjut Belanja</a>
        </div>

        @if ($items->isEmpty())
            <div class="card-surface p-14 text-center">
                <svg class="w-16 h-16 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <h2 class="mt-4 text-lg font-bold text-slate-800">Keranjang belanja Anda masih kosong</h2>
                <p class="mt-1 text-sm text-slate-500">Yuk jelajahi ribuan produk pilihan dengan promo menarik di Arkana Marketplace.</p>
                <a href="{{ route('catalog.index') }}" class="btn-primary mt-6">Mulai Belanja</a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Cart Items Grouped by Store -->
                <div class="lg:col-span-8 space-y-5">
                    @if ($has_stock_issues)
                        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            Beberapa item di keranjang melebihi stok terbaru. Mohon kurangi jumlah atau hapus item tersebut sebelum checkout.
                        </div>
                    @endif

                    @foreach ($grouped as $storeName => $storeItems)
                        <div class="card-surface overflow-hidden">
                            <div class="bg-slate-50 border-b border-slate-200/80 px-5 py-3 flex items-center gap-2">
                                <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l1-5h16l1 5M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-6h6v6"/>
                                </svg>
                                <span class="text-sm font-bold text-slate-800">{{ $storeName }}</span>
                            </div>

                            <div class="divide-y divide-slate-100">
                                @foreach ($storeItems as $item)
                                    @php $product = $item->product; @endphp
                                    <div class="p-5 flex flex-col sm:flex-row sm:items-center gap-4" data-cart-row="{{ $item->id }}">
                                        <a href="{{ route('catalog.show', $product) }}" class="shrink-0">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                                 class="h-20 w-20 rounded-xl object-cover border border-slate-200 bg-slate-50">
                                        </a>

                                        <div class="flex-1 min-w-0">
                                            <a href="{{ route('catalog.show', $product) }}" class="text-sm font-bold text-slate-900 hover:text-primary line-clamp-2">
                                                {{ $product->name }}
                                            </a>
                                            <p class="text-sm font-extrabold text-primary mt-1">{{ $product->formatted_price }}</p>
                                            @if ($item->quantity > $product->quantity)
                                                <p class="text-xs font-semibold text-rose-600 mt-1">Stok tersisa hanya {{ $product->quantity }} unit</p>
                                            @else
                                                <p class="text-xs text-slate-400 mt-0.5">Stok tersedia: {{ $product->quantity }}</p>
                                            @endif
                                        </div>

                                        <div class="flex items-center justify-between sm:justify-end gap-4">
                                            <!-- Quantity Form -->
                                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max(1, $product->quantity) }}"
                                                       onchange="this.form.submit()"
                                                       aria-label="Jumlah {{ $product->name }}"
                                                       class="w-20 rounded-xl border-slate-300 text-center text-sm font-semibold focus:border-primary focus:ring-primary">
                                            </form>

                                            <div class="text-right min-w-[110px]">
                                                <p class="text-xs text-slate-400">Subtotal</p>
                                                <p class="text-sm font-extrabold text-slate-900">{{ \App\Support\Money::format($item->subtotal) }}</p>
                                            </div>

                                            <form action="{{ route('cart.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus" class="p-2 text-slate-400 hover:text-rose-600 transition rounded-lg hover:bg-rose-50">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Summary Card -->
                <div class="lg:col-span-4">
                    <div class="card-surface p-6 sticky top-24 space-y-4">
                        <h2 class="text-lg font-bold text-slate-900">Ringkasan Belanja</h2>

                        <!-- Free Shipping Progress -->
                        @php
                            $threshold = \App\Services\CheckoutService::FREE_SHIPPING_THRESHOLD;
                            $remaining = max(0, $threshold - $subtotal);
                            $percent = min(100, round(($subtotal / $threshold) * 100));
                        @endphp
                        <div class="rounded-xl bg-primary-50 border border-primary-100 p-3.5 text-xs">
                            @if ($remaining === 0)
                                <p class="font-bold text-accent">Selamat! Anda berhak atas Gratis Ongkir Reguler.</p>
                            @else
                                <p class="text-slate-700">Tambah belanja <strong>{{ \App\Support\Money::format($remaining) }}</strong> lagi untuk <strong>Gratis Ongkir Reguler</strong>.</p>
                            @endif
                            <div class="mt-2 h-1.5 w-full rounded-full bg-white overflow-hidden">
                                <div class="h-full rounded-full bg-accent transition-all" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        <div class="space-y-2.5 text-sm pt-2 border-t border-slate-100">
                            <div class="flex justify-between text-slate-600">
                                <span>Total Item</span>
                                <span class="font-semibold text-slate-800">{{ $total_quantity }} barang</span>
                            </div>
                            <div class="flex justify-between text-base font-extrabold text-slate-900 pt-2 border-t border-slate-100">
                                <span>Subtotal</span>
                                <span class="text-primary">{{ \App\Support\Money::format($subtotal) }}</span>
                            </div>
                        </div>

                        <p class="text-xs text-slate-400">Ongkos kirim dan potongan voucher dapat dipilih di halaman checkout.</p>

                        @if ($has_stock_issues)
                            <button type="button" disabled class="btn-primary w-full py-3 opacity-50 cursor-not-allowed">
                                Perbaiki Stok Sebelum Checkout
                            </button>
                        @else
                            <a href="{{ route('checkout.index') }}" class="btn-accent w-full py-3 text-center">
                                Lanjut ke Checkout &rarr;
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
