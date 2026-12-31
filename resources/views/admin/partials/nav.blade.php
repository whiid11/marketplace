<div class="flex flex-wrap items-center gap-2 pb-4 border-b border-slate-200">
    @php
        $links = [
            ['route' => 'admin.dashboard', 'label' => 'Ringkasan'],
            ['route' => 'admin.products.index', 'label' => 'Moderasi Produk'],
            ['route' => 'admin.orders.index', 'label' => 'Pesanan'],
            ['route' => 'admin.users.index', 'label' => 'Pengguna'],
            ['route' => 'admin.categories.index', 'label' => 'Kategori'],
            ['route' => 'admin.vouchers.index', 'label' => 'Voucher Promo'],
        ];
    @endphp
    @foreach ($links as $link)
        <a href="{{ route($link['route']) }}"
           class="rounded-xl px-4 py-2 text-xs font-bold border transition {{ request()->routeIs($link['route']) ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">
            {{ $link['label'] }}
        </a>
    @endforeach
</div>
