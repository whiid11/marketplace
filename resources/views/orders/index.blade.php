<x-app-layout title="Pesanan Saya">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pesanan Saya</h1>
                <p class="text-sm text-slate-500 mt-0.5">Pantau status pembayaran dan pengiriman belanjaan Anda</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="btn-outline text-xs">Belanja Lagi</a>
        </div>

        <!-- Status Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-6">
            @php
                $tabs = [
                    'all' => 'Semua',
                    'pending_payment' => 'Menunggu Bayar',
                    'being_packed' => 'Dikemas',
                    'shipped' => 'Dikirim',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <a href="{{ route('orders.index', ['status' => $key]) }}"
                   class="whitespace-nowrap rounded-xl px-4 py-2 text-xs font-semibold border transition {{ $status === $key ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">
                    {{ $label }}
                    @if ($key !== 'all' && ($statusCounts[$key] ?? 0) > 0)
                        <span class="ml-1 rounded-full px-1.5 py-0.5 text-[10px] {{ $status === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                            {{ $statusCounts[$key] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        @forelse ($orders as $order)
            @php $st = $order->statusEnum(); @endphp
            <div class="card-surface overflow-hidden mb-4">
                <div class="bg-slate-50 border-b border-slate-200/80 px-5 py-3 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-bold text-slate-900">{{ $order->order_number ?? '#'.$order->id }}</span>
                        <span class="text-slate-300">•</span>
                        <span class="text-slate-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        <span class="text-slate-300">•</span>
                        <span class="text-slate-600">{{ $order->paymentMethodEnum()->label() }}</span>
                    </div>
                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $st->badgeClass() }}">
                        {{ $st->label() }}
                    </span>
                </div>

                <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-3 flex-1">
                        @foreach ($order->items as $item)
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="h-14 w-14 rounded-xl object-cover border border-slate-200 shrink-0 bg-slate-50">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-800 truncate">{{ $item->product_name }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $item->quantity }} barang × {{ $item->formatted_unit_price }}
                                        @if ($item->store)
                                            • <span class="font-medium">{{ $item->store->name }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="md:text-right border-t md:border-t-0 pt-3 md:pt-0 border-slate-100 shrink-0 space-y-2">
                        <div>
                            <p class="text-xs text-slate-500">Total Belanja</p>
                            <p class="text-lg font-extrabold text-primary">{{ $order->formatted_total }}</p>
                        </div>
                        <div class="flex flex-wrap md:justify-end gap-2">
                            <a href="{{ route('orders.show', $order) }}" class="btn-primary py-2 px-4 text-xs">
                                Lihat Detail
                            </a>
                            <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="btn-outline py-2 px-3 text-xs">
                                Invoice
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card-surface p-12 text-center">
                <h2 class="text-lg font-bold text-slate-800">Belum ada pesanan</h2>
                <p class="text-sm text-slate-500 mt-1">Riwayat transaksi belanja Anda akan muncul di halaman ini.</p>
                <a href="{{ route('catalog.index') }}" class="btn-primary mt-5">Mulai Belanja</a>
            </div>
        @endforelse

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</x-app-layout>
