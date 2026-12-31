<x-app-layout title="Dashboard Pembeli">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Halo, {{ Auth::user()->name }}!</h1>
                <p class="text-sm text-slate-500 mt-0.5">Ringkasan aktivitas belanja dan status pesanan terbaru Anda</p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('catalog.index') }}" class="btn-primary text-xs">Jelajahi Katalog</a>
                <a href="{{ route('profile.edit') }}" class="btn-outline text-xs">Profil & Alamat</a>
            </div>
        </div>

        <!-- KPI Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pesanan</p>
                <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $totalOrders }}</p>
            </div>
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pesanan Berjalan</p>
                <p class="mt-2 text-2xl font-extrabold text-amber-600">{{ $activeOrders }}</p>
            </div>
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Wishlist Tersimpan</p>
                <p class="mt-2 text-2xl font-extrabold text-rose-600">{{ $wishlistCount }}</p>
            </div>
            <div class="card-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Belanja</p>
                <p class="mt-2 text-xl font-extrabold text-primary">{{ \App\Support\Money::format($totalSpent) }}</p>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="card-surface overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Pesanan Terbaru</h2>
                <a href="{{ route('orders.index') }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua &rarr;</a>
            </div>

            @if ($recentOrders->isEmpty())
                <div class="p-10 text-center text-sm text-slate-500">
                    Anda belum memiliki riwayat pesanan. <a href="{{ route('catalog.index') }}" class="font-semibold text-primary hover:underline">Mulai belanja sekarang</a>.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-3 text-left">No. Pesanan</th>
                                <th class="px-6 py-3 text-left">Tanggal</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-right">Total</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentOrders as $order)
                                @php $st = $order->statusEnum(); @endphp
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-6 py-3.5 font-bold text-slate-800">{{ $order->order_number ?? '#'.$order->id }}</td>
                                    <td class="px-6 py-3.5 text-slate-500">{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-3.5">
                                        <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $st->badgeClass() }}">{{ $st->label() }}</span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right font-bold text-primary">{{ $order->formatted_total }}</td>
                                    <td class="px-6 py-3.5 text-right">
                                        <a href="{{ route('orders.show', $order) }}" class="text-xs font-bold text-primary hover:underline">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
