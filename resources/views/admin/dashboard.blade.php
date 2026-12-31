<x-app-layout title="Admin Dashboard">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-accent">Admin Control Panel</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Ringkasan Platform</h1>
            <p class="text-sm text-slate-500 mt-0.5">Pantau performa transaksi, moderasi produk, pengguna, dan promo marketplace</p>
        </div>

        @include('admin.partials.nav')

        <!-- KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total GMV</p>
                <p class="mt-2 text-2xl font-extrabold text-primary">{{ \App\Support\Money::format($gmv) }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $totalOrders }} total pesanan ({{ $activeOrdersCount }} aktif)</p>
            </div>
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Menunggu Moderasi</p>
                <p class="mt-2 text-2xl font-extrabold {{ $pendingProductsCount > 0 ? 'text-amber-600' : 'text-emerald-600' }}">{{ $pendingProductsCount }}</p>
                <a href="{{ route('admin.products.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-primary hover:underline mt-1 inline-block">
                    {{ $approvedProductsCount }} produk aktif &rarr;
                </a>
            </div>
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengguna & Toko</p>
                <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $totalUsers }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $buyersCount }} buyer • {{ $sellersCount }} seller • {{ $storesCount }} toko</p>
            </div>
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Voucher Aktif</p>
                <p class="mt-2 text-2xl font-extrabold text-accent">{{ $activeVouchersCount }}</p>
                <a href="{{ route('admin.vouchers.index') }}" class="text-xs font-semibold text-primary hover:underline mt-1 inline-block">Kelola promo &rarr;</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Pending Product Queue -->
            <div class="lg:col-span-7 card-surface overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">Antrean Moderasi Produk</h2>
                    <a href="{{ route('admin.products.index', ['status' => 'pending']) }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua &rarr;</a>
                </div>
                @if ($pendingProducts->isEmpty())
                    <div class="p-8 text-center text-sm text-slate-500">Semua produk sudah ditinjau. Tidak ada antrean moderasi.</div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($pendingProducts as $product)
                            <div class="p-4 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-xl object-cover border border-slate-200 shrink-0">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900 truncate">{{ $product->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $product->store?->name ?? $product->seller->name }} • {{ $product->formatted_price }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <form action="{{ route('admin.products.approve', $product) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700">Setujui</button>
                                    </form>
                                    <form action="{{ route('admin.products.reject', $product) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="rounded-lg bg-rose-100 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-200">Tolak</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Category Distribution -->
            <div class="lg:col-span-5 card-surface p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">Distribusi Kategori Produk</h2>
                    <a href="{{ route('admin.categories.index') }}" class="text-xs font-bold text-primary hover:underline">Kelola</a>
                </div>
                @php $maxCount = max(1, (int) $categoryStats->max('products_count')); @endphp
                <div class="space-y-3">
                    @foreach ($categoryStats as $cat)
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-semibold text-slate-700">{{ $cat->name }}</span>
                                <span class="text-slate-500">{{ $cat->products_count }} produk</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-primary" style="width: {{ round(($cat->products_count / $maxCount) * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Orders Management Table -->
        <div class="card-surface overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-primary hover:underline">Kelola Semua Pesanan &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">No. Pesanan</th>
                            <th class="px-5 py-3 text-left">Pembeli</th>
                            <th class="px-5 py-3 text-left">Total</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-right">Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($orders as $order)
                            @php $st = $order->statusEnum(); @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('orders.show', $order) }}" class="font-bold text-primary hover:underline">{{ $order->order_number ?? '#'.$order->id }}</a>
                                    <p class="text-xs text-slate-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $order->user->name }}</td>
                                <td class="px-5 py-3.5 font-bold text-slate-900">{{ $order->formatted_total }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $st->badgeClass() }}">{{ $st->label() }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="inline-flex items-center gap-2">
                                        @csrf @method('PATCH')
                                        <select name="status" class="input-field py-1.5 text-xs w-40">
                                            @foreach (\App\Enums\OrderStatus::cases() as $case)
                                                <option value="{{ $case->value }}" @selected($st === $case)>{{ $case->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-primary py-1.5 px-3 text-xs">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
