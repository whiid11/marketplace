<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $order->order_number ?? '#'.$order->id }} — Arkana Marketplace</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white text-slate-800 p-6 sm:p-10 font-sans">
    <div class="max-w-3xl mx-auto border border-slate-200 rounded-2xl p-8">
        <div class="flex items-start justify-between border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-primary">ARKANA MARKETPLACE</h1>
                <p class="text-xs text-slate-500 mt-1">Invoice Pembelian Resmi</p>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-slate-900">{{ $order->order_number ?? '#'.$order->id }}</p>
                <p class="text-xs text-slate-500">{{ $order->created_at->format('d F Y, H:i') }} WIB</p>
                <p class="mt-1 inline-block rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-700">
                    {{ $order->statusEnum()->label() }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 py-6 border-b border-slate-200 text-sm">
            <div>
                <p class="text-xs font-bold uppercase text-slate-400 mb-1">Diterbitkan Untuk</p>
                <p class="font-bold text-slate-900">{{ $order->recipient_name ?? $order->user->name }}</p>
                <p class="text-slate-600">{{ $order->recipient_phone }}</p>
                <p class="text-slate-600">{{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold uppercase text-slate-400 mb-1">Pembayaran & Pengiriman</p>
                <p class="font-semibold text-slate-800">{{ $order->paymentMethodEnum()->label() }}</p>
                <p class="text-slate-600">Status: {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Dibayar' }}</p>
                <p class="text-slate-600">Kurir: {{ strtoupper($order->shipping_method) }} {{ $order->tracking_number ? '('.$order->tracking_number.')' : '' }}</p>
            </div>
        </div>

        <table class="w-full text-sm my-6">
            <thead>
                <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-500">
                    <th class="py-2">Produk</th>
                    <th class="py-2">Toko</th>
                    <th class="py-2 text-center">Qty</th>
                    <th class="py-2 text-right">Harga Satuan</th>
                    <th class="py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($order->items as $item)
                    <tr>
                        <td class="py-3 font-medium text-slate-900">{{ $item->product_name }}</td>
                        <td class="py-3 text-slate-600">{{ $item->store?->name ?? '—' }}</td>
                        <td class="py-3 text-center">{{ $item->quantity }}</td>
                        <td class="py-3 text-right">{{ $item->formatted_unit_price }}</td>
                        <td class="py-3 text-right font-semibold">{{ $item->formatted_subtotal }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t border-slate-200 pt-4 space-y-1.5 text-sm max-w-xs ml-auto">
            <div class="flex justify-between text-slate-600">
                <span>Subtotal</span>
                <span>{{ \App\Support\Money::format($order->subtotal ?: $order->total) }}</span>
            </div>
            <div class="flex justify-between text-slate-600">
                <span>Ongkos Kirim</span>
                <span>{{ (float) $order->shipping_cost > 0 ? \App\Support\Money::format($order->shipping_cost) : 'GRATIS' }}</span>
            </div>
            @if ((float) $order->discount_amount > 0)
                <div class="flex justify-between text-emerald-700">
                    <span>Diskon ({{ $order->voucher_code }})</span>
                    <span>-{{ \App\Support\Money::format($order->discount_amount) }}</span>
                </div>
            @endif
            <div class="flex justify-between text-base font-extrabold text-primary pt-2 border-t border-slate-200">
                <span>Total Bayar</span>
                <span>{{ $order->formatted_total }}</span>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between print:hidden">
            <a href="{{ route('orders.show', $order) }}" class="text-sm font-semibold text-primary hover:underline">&larr; Kembali</a>
            <button type="button" onclick="window.print()" class="btn-primary">Cetak / Simpan PDF</button>
        </div>
    </div>
</body>
</html>
