<x-app-layout :title="'Pesanan '.($order->order_number ?? '#'.$order->id)">
    @php
        $status = $order->statusEnum();
        $step = $status->stepIndex();
        $steps = [
            0 => 'Pesanan Dibuat',
            1 => 'Dibayar',
            2 => 'Dikemas',
            3 => 'Dikirim',
            4 => 'Selesai',
        ];
    @endphp

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-primary hover:underline">&larr; Kembali ke Daftar Pesanan</a>
                <h1 class="mt-1 text-2xl font-extrabold text-slate-900">{{ $order->order_number ?? 'Pesanan #'.$order->id }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">Dipesan pada {{ $order->created_at->format('d F Y, H:i') }} WIB</p>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $status->badgeClass() }}">
                    {{ $status->label() }}
                </span>
                <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="btn-outline py-2 px-3.5 text-xs">
                    Cetak Invoice
                </a>
            </div>
        </div>

        <!-- Visual Order Stepper -->
        @if ($status !== \App\Enums\OrderStatus::CANCELLED)
            <div class="card-surface p-6">
                <div class="grid grid-cols-5 gap-2">
                    @foreach ($steps as $idx => $label)
                        @php $done = $step >= $idx; @endphp
                        <div class="flex flex-col items-center text-center">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold {{ $done ? 'bg-accent text-white' : 'bg-slate-100 text-slate-400' }}">
                                @if ($done)
                                    ✓
                                @else
                                    {{ $idx + 1 }}
                                @endif
                            </div>
                            <p class="mt-2 text-[11px] sm:text-xs font-semibold {{ $done ? 'text-slate-900' : 'text-slate-400' }}">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Simulated Local Payment Action Box -->
        @can('pay', $order)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-amber-900">Menunggu Pembayaran ({{ $order->paymentMethodEnum()->label() }})</h2>
                    <p class="text-sm text-amber-800 mt-1">
                        Total tagihan: <strong>{{ $order->formatted_total }}</strong>.
                        @if ($order->payment_method === 'bank_transfer')
                            No. Virtual Account Arkana: <strong class="font-mono">8801{{ str_pad((string) $order->id, 10, '0', STR_PAD_LEFT) }}</strong>
                        @elseif ($order->payment_method === 'ewallet')
                            Kode Bayar QRIS/E-Wallet: <strong class="font-mono">QR-{{ $order->order_number }}</strong>
                        @endif
                    </p>
                </div>
                <form action="{{ route('orders.pay', $order) }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="btn-accent py-2.5 px-5">
                        Konfirmasi Pembayaran Sekarang
                    </button>
                </form>
            </div>
        @endcan

        <!-- Buyer Actions (Confirm Delivery / Cancel) -->
        @if (Auth::user()->can('confirmDelivery', $order) || Auth::user()->can('cancel', $order))
            <div class="card-surface p-5 flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-slate-600">
                    @can('confirmDelivery', $order)
                        Paket sudah sampai di tangan Anda? Konfirmasi penerimaan agar pesanan selesai dan Anda bisa menulis ulasan.
                    @else
                        Ingin membatalkan pesanan ini? Stok produk akan otomatis dikembalikan.
                    @endcan
                </p>
                <div class="flex items-center gap-2.5">
                    @can('confirmDelivery', $order)
                        <form action="{{ route('orders.confirmDelivery', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-accent py-2 text-xs">Pesanan Diterima</button>
                        </form>
                    @endcan
                    @can('cancel', $order)
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition">
                                Batalkan Pesanan
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        @endif

        <!-- Shipping & Payment Metadata -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="card-surface p-6">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Informasi Pengiriman</h2>
                <dl class="space-y-1.5 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">Penerima</dt>
                        <dd class="font-semibold text-slate-800 text-right">{{ $order->recipient_name ?? $order->user->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">Telepon</dt>
                        <dd class="font-medium text-slate-800 text-right">{{ $order->recipient_phone ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">Alamat</dt>
                        <dd class="text-slate-700 text-right">{{ $order->shipping_address ?? '—' }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">Kurir / Layanan</dt>
                        <dd class="font-semibold uppercase text-slate-800 text-right">{{ $order->shipping_method }}</dd>
                    </div>
                    @if ($order->tracking_number)
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">Nomor Resi</dt>
                            <dd class="font-mono font-bold text-primary text-right">{{ $order->tracking_number }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="card-surface p-6">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Rincian Pembayaran</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Metode</dt>
                        <dd class="font-semibold text-slate-800">{{ $order->paymentMethodEnum()->label() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Status Pembayaran</dt>
                        <dd class="font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Dibayar' }}
                        </dd>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-100">
                        <dt class="text-slate-500">Subtotal Produk</dt>
                        <dd class="font-medium text-slate-800">{{ \App\Support\Money::format($order->subtotal ?: $order->total) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Ongkos Kirim</dt>
                        <dd class="font-medium text-slate-800">{{ (float) $order->shipping_cost > 0 ? \App\Support\Money::format($order->shipping_cost) : 'GRATIS' }}</dd>
                    </div>
                    @if ((float) $order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-700">
                            <dt>Voucher ({{ $order->voucher_code }})</dt>
                            <dd class="font-semibold">-{{ \App\Support\Money::format($order->discount_amount) }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between pt-2 border-t border-slate-200 text-base font-extrabold text-primary">
                        <dt>Total Bayar</dt>
                        <dd>{{ $order->formatted_total }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card-surface overflow-hidden">
            <div class="bg-slate-50 border-b border-slate-200 px-6 py-3.5">
                <h2 class="text-sm font-bold text-slate-900">Daftar Produk ({{ $order->items->count() }})</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($order->items as $item)
                    @php $ist = $item->statusEnum(); @endphp
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="h-16 w-16 rounded-xl object-cover border border-slate-200 shrink-0">
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $item->product_name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $item->quantity }} × {{ $item->formatted_unit_price }}
                                    @if ($item->store)
                                        • Toko: <strong>{{ $item->store->name }}</strong>
                                    @endif
                                </p>
                                <div class="mt-1.5 flex flex-wrap items-center gap-2">
                                    <span class="inline-flex rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $ist->badgeClass() }}">
                                        {{ $ist->label() }}
                                    </span>
                                    @if ($item->tracking_number)
                                        <span class="text-xs font-mono text-slate-600">Resi: {{ $item->tracking_number }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:flex-col sm:items-end gap-2">
                            <p class="text-sm font-extrabold text-slate-900">{{ $item->formatted_subtotal }}</p>
                            @if ($status === \App\Enums\OrderStatus::COMPLETED && $item->product && ! $item->product->trashed() && Auth::id() === $order->user_id)
                                <a href="{{ route('catalog.show', $item->product) }}#ulasan"
                                   class="text-xs font-bold text-accent hover:underline">
                                    Tulis Ulasan &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
