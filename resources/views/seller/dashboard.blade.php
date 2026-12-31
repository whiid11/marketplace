<x-app-layout title="Seller Center">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Top Bar -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-accent">Seller Center</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    {{ $store ? $store->name : 'Halo, '.Auth::user()->name }}
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">Kelola katalog produk, stok, dan pemenuhan pesanan toko Anda</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('seller.products.create') }}" class="btn-accent text-xs">+ Tambah Produk</a>
                <a href="{{ route('seller.orders.index') }}" class="btn-primary text-xs">
                    Pesanan Masuk
                    @if ($pendingOrderItemsCount > 0)
                        <span class="rounded-full bg-white/20 px-1.5 py-0.5 text-[10px]">{{ $pendingOrderItemsCount }}</span>
                    @endif
                </a>
                @if ($store)
                    <a href="{{ route('stores.public', $store) }}" class="btn-outline text-xs">Lihat Toko Publik</a>
                    <a href="{{ route('seller.stores.edit', $store) }}" class="btn-outline text-xs">Pengaturan Toko</a>
                @else
                    <a href="{{ route('seller.stores.create') }}" class="btn-primary text-xs">Buat Toko Sekarang</a>
                @endif
            </div>
        </div>

        @if (! $store)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-bold text-amber-900">Anda belum memiliki profil toko</h2>
                    <p class="text-xs text-amber-800 mt-0.5">Buat toko terlebih dahulu agar dapat mengunggah produk dan tampil di etalase Arkana Marketplace.</p>
                </div>
                <a href="{{ route('seller.stores.create') }}" class="btn-primary text-xs shrink-0">Buat Toko</a>
            </div>
        @endif

        <!-- Real KPI Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pendapatan</p>
                <p class="mt-2 text-2xl font-extrabold text-primary">{{ \App\Support\Money::format($totalRevenue) }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $totalUnitsSold }} unit terjual</p>
            </div>
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Produk Anda</p>
                <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $products->count() }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $approvedCount }} aktif • {{ $pendingCount }} menunggu</p>
            </div>
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Perlu Dikemas</p>
                <p class="mt-2 text-2xl font-extrabold {{ $pendingOrderItemsCount > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ $pendingOrderItemsCount }}</p>
                <a href="{{ route('seller.orders.index', ['status' => 'being_packed']) }}" class="text-xs font-semibold text-primary hover:underline mt-1 inline-block">Proses sekarang &rarr;</a>
            </div>
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Toko</p>
                @if ($store && $store->is_active)
                    <p class="mt-2 text-2xl font-extrabold text-emerald-600">Aktif</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $store->city ?? 'Indonesia' }}</p>
                @else
                    <p class="mt-2 text-2xl font-extrabold text-amber-600">Belum Dibuat</p>
                    <a href="{{ route('seller.stores.create') }}" class="text-xs font-semibold text-primary hover:underline mt-1 inline-block">Lengkapi toko &rarr;</a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Recent Incoming Order Items -->
            <div class="lg:col-span-8 card-surface overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">Pesanan Masuk Terbaru</h2>
                    <a href="{{ route('seller.orders.index') }}" class="text-xs font-bold text-primary hover:underline">Kelola Semua &rarr;</a>
                </div>
                @if ($recentOrderItems->isEmpty())
                    <div class="p-10 text-center text-sm text-slate-500">Belum ada pesanan masuk untuk toko Anda.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                                <tr>
                                    <th class="px-5 py-3 text-left">Pesanan / Produk</th>
                                    <th class="px-5 py-3 text-left">Pembeli</th>
                                    <th class="px-5 py-3 text-left">Status</th>
                                    <th class="px-5 py-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($recentOrderItems as $item)
                                    @php $ist = $item->statusEnum(); @endphp
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="px-5 py-3.5">
                                            <p class="font-bold text-slate-800">{{ $item->product_name }}</p>
                                            <p class="text-xs text-slate-400">{{ $item->order->order_number ?? '#'.$item->order_id }} • Qty {{ $item->quantity }}</p>
                                        </td>
                                        <td class="px-5 py-3.5 text-slate-600">{{ $item->order->recipient_name ?? $item->order->user->name }}</td>
                                        <td class="px-5 py-3.5">
                                            <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $ist->badgeClass() }}">{{ $ist->label() }}</span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right font-bold text-primary">{{ $item->formatted_subtotal }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Low Stock Alerts & Quick Links -->
            <div class="lg:col-span-4 space-y-6">
                <div class="card-surface p-5">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm font-bold text-slate-900">Peringatan Stok Menipis</h2>
                        <a href="{{ route('seller.products.index') }}" class="text-xs font-semibold text-primary hover:underline">Kelola</a>
                    </div>
                    @forelse ($lowStockProducts as $low)
                        <div class="py-2.5 flex items-center justify-between gap-3 border-t border-slate-100 first:border-t-0">
                            <p class="text-xs font-semibold text-slate-700 truncate">{{ $low->name }}</p>
                            <a href="{{ route('seller.products.edit', $low) }}"
                               class="shrink-0 rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-bold text-rose-700 hover:bg-rose-200">
                                Sisa {{ $low->quantity }}
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Semua produk memiliki stok aman (&gt; 5 unit).</p>
                    @endforelse
                </div>

                <div class="card-surface p-5 space-y-2">
                    <h2 class="text-sm font-bold text-slate-900 mb-3">Menu Cepat Penjual</h2>
                    <a href="{{ route('seller.products.index') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:border-primary hover:text-primary transition">
                        <span>Kelola Daftar Produk</span><span>&rarr;</span>
                    </a>
                    <a href="{{ route('seller.orders.index') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:border-primary hover:text-primary transition">
                        <span>Proses Pengiriman Pesanan</span><span>&rarr;</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:border-primary hover:text-primary transition">
                        <span>Profil Akun</span><span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
