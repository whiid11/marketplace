<x-app-layout title="Pesanan Masuk Toko">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('seller.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">&larr; Kembali ke Seller Center</a>
                <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Pesanan Masuk Toko</h1>
                <p class="text-sm text-slate-500 mt-0.5">Kemas pesanan, masukkan nomor resi, dan perbarui status pengiriman pembeli</p>
            </div>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @foreach (['all' => 'Semua', 'pending_payment' => 'Menunggu Bayar', 'being_packed' => 'Perlu Dikemas', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $key => $label)
                <a href="{{ route('seller.orders.index', ['status' => $key]) }}"
                   class="whitespace-nowrap rounded-xl border px-3.5 py-2 text-xs font-semibold transition {{ $status === $key ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="space-y-4">
            @forelse ($orderItems as $item)
                @php $ist = $item->statusEnum(); @endphp
                <div class="card-surface p-5 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100 text-xs">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-bold text-slate-900">{{ $item->order->order_number ?? '#'.$item->order_id }}</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-slate-500">{{ $item->created_at->format('d M Y, H:i') }}</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-slate-600">Pembeli: <strong>{{ $item->order->recipient_name ?? $item->order->user->name }}</strong></span>
                        </div>
                        <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $ist->badgeClass() }}">{{ $ist->label() }}</span>
                    </div>

                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="h-16 w-16 rounded-xl object-cover border border-slate-200 shrink-0">
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $item->product_name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $item->quantity }} × {{ $item->formatted_unit_price }} = <strong class="text-primary">{{ $item->formatted_subtotal }}</strong></p>
                                <p class="text-xs text-slate-500 mt-1">
                                    Alamat: {{ $item->order->shipping_address }}, {{ $item->order->shipping_city }} ({{ strtoupper($item->order->shipping_method) }})
                                </p>
                                @if ($item->tracking_number)
                                    <p class="text-xs font-mono font-bold text-primary mt-1">Resi: {{ $item->tracking_number }}</p>
                                @endif
                            </div>
                        </div>

                        @if (in_array($item->item_status, ['paid', 'being_packed', 'shipped'], true))
                            <form action="{{ route('seller.orders.updateStatus', $item) }}" method="POST" class="flex flex-wrap items-center gap-2 shrink-0">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="tracking_number" value="{{ $item->tracking_number }}"
                                       placeholder="Nomor Resi (mis. JNE12345)" class="input-field py-2 text-xs w-48">
                                <select name="item_status" class="input-field py-2 text-xs w-40">
                                    <option value="being_packed" @selected($item->item_status === 'being_packed')>Sedang Dikemas</option>
                                    <option value="shipped" @selected($item->item_status === 'shipped')>Tandai Dikirim</option>
                                </select>
                                <button type="submit" class="btn-primary py-2 px-4 text-xs">Update</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="card-surface p-12 text-center text-sm text-slate-500">
                    Belum ada pesanan masuk dengan filter ini.
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $orderItems->links() }}</div>
    </div>
</x-app-layout>
