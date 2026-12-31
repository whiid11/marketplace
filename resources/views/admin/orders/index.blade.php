<x-app-layout title="Manajemen Pesanan — Admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-accent">Admin Control Panel</p>
            <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Semua Pesanan</h1>
        </div>

        @include('admin.partials.nav')

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto">
                @foreach (['all' => 'Semua', 'pending_payment' => 'Menunggu Bayar', 'being_packed' => 'Dikemas', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $key => $label)
                    <a href="{{ route('admin.orders.index', ['status' => $key, 'q' => request('q')]) }}"
                       class="whitespace-nowrap rounded-xl border px-3.5 py-2 text-xs font-semibold transition {{ $status === $key ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('admin.orders.index') }}" class="flex gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="No. pesanan / pembeli..." class="input-field py-2 text-xs w-56">
                <button type="submit" class="btn-outline py-2 px-3 text-xs">Cari</button>
            </form>
        </div>

        <div class="card-surface overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Pesanan</th>
                            <th class="px-5 py-3 text-left">Pembeli & Pengiriman</th>
                            <th class="px-5 py-3 text-left">Total</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-right">Update Status & Resi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($orders as $order)
                            @php $st = $order->statusEnum(); @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-4">
                                    <a href="{{ route('orders.show', $order) }}" class="font-bold text-primary hover:underline">{{ $order->order_number ?? '#'.$order->id }}</a>
                                    <p class="text-xs text-slate-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                    <p class="text-xs text-slate-500">{{ $order->items->count() }} item</p>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600">
                                    <p class="font-bold text-slate-800">{{ $order->recipient_name ?? $order->user->name }}</p>
                                    <p>{{ $order->shipping_city ?? '—' }} • {{ $order->paymentMethodEnum()->label() }}</p>
                                </td>
                                <td class="px-5 py-4 font-bold text-primary">{{ $order->formatted_total }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $st->badgeClass() }}">{{ $st->label() }}</span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="inline-flex flex-wrap justify-end items-center gap-2">
                                        @csrf @method('PATCH')
                                        <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="Resi (opsional)" class="input-field py-1.5 text-xs w-36">
                                        <select name="status" class="input-field py-1.5 text-xs w-40">
                                            @foreach (\App\Enums\OrderStatus::cases() as $case)
                                                <option value="{{ $case->value }}" @selected($st === $case)>{{ $case->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-primary py-1.5 px-3 text-xs">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">Tidak ada pesanan ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
