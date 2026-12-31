<x-app-layout title="Moderasi Produk — Admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-accent">Admin Control Panel</p>
            <h1 class="text-2xl font-extrabold text-slate-900">Moderasi & Manajemen Produk</h1>
        </div>

        @include('admin.partials.nav')

        <!-- Filters -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto">
                @foreach (['all' => 'Semua', 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $key => $label)
                    <a href="{{ route('admin.products.index', ['status' => $key, 'q' => request('q')]) }}"
                       class="rounded-xl border px-3.5 py-2 text-xs font-semibold transition {{ $status === $key ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">
                        {{ $label }}
                        @if ($key !== 'all' && ($counts[$key] ?? 0) > 0)
                            <span class="ml-1 rounded-full px-1.5 py-0.5 text-[10px] {{ $status === $key ? 'bg-white/20' : 'bg-slate-100' }}">{{ $counts[$key] }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..." class="input-field py-2 text-xs w-56">
                <button type="submit" class="btn-outline py-2 px-3 text-xs">Cari</button>
            </form>
        </div>

        <div class="card-surface overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Produk</th>
                            <th class="px-5 py-3 text-left">Penjual / Toko</th>
                            <th class="px-5 py-3 text-left">Harga & Stok</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-right">Aksi Moderasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($products as $product)
                            @php $pst = $product->statusEnum(); @endphp
                            <tr class="hover:bg-slate-50/60" x-data="{ rejectOpen: false }">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-xl object-cover border border-slate-200 shrink-0">
                                        <div class="min-w-0 max-w-xs">
                                            <a href="{{ route('catalog.show', $product) }}" class="font-bold text-slate-900 hover:text-primary block truncate">{{ $product->name }}</a>
                                            <p class="text-xs text-slate-400">{{ $product->category_name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600">
                                    <p class="font-bold text-slate-800">{{ $product->store?->name ?? 'Tanpa Toko' }}</p>
                                    <p>{{ $product->seller->name }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-bold text-primary">{{ $product->formatted_price }}</p>
                                    <p class="text-xs text-slate-400">Stok: {{ $product->quantity }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $pst->badgeClass() }}">{{ $pst->label() }}</span>
                                    @if ($product->is_featured)
                                        <span class="ml-1 inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">Unggulan</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right space-y-2">
                                    <div class="inline-flex flex-wrap justify-end gap-2">
                                        @if ($product->status !== 'approved')
                                            <form action="{{ route('admin.products.approve', $product) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700">Setujui</button>
                                            </form>
                                        @endif
                                        @if ($product->status !== 'rejected')
                                            <button type="button" @click="rejectOpen = !rejectOpen" class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-800 hover:bg-amber-200">Tolak</button>
                                        @endif
                                        <form action="{{ route('admin.products.featured', $product) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:border-primary">
                                                {{ $product->is_featured ? 'Hapus Unggulan' : 'Unggulkan' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-100">Hapus</button>
                                        </form>
                                    </div>
                                    <form x-show="rejectOpen" x-cloak action="{{ route('admin.products.reject', $product) }}" method="POST" class="flex justify-end gap-2 pt-2">
                                        @csrf @method('PATCH')
                                        <input type="text" name="rejection_reason" placeholder="Alasan penolakan (opsional)..." class="input-field py-1.5 text-xs w-60">
                                        <button type="submit" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-bold text-white">Kirim Tolak</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">Tidak ada produk yang cocok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>
