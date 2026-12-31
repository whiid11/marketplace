<x-app-layout title="Kelola Produk Toko">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('seller.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">&larr; Kembali ke Seller Center</a>
                <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Produk Saya</h1>
            </div>
            <a href="{{ route('seller.products.create') }}" class="btn-accent text-xs">+ Tambah Produk Baru</a>
        </div>

        <!-- Filter & Search -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto">
                @foreach (['all' => 'Semua', 'approved' => 'Disetujui', 'pending' => 'Menunggu', 'rejected' => 'Ditolak'] as $key => $label)
                    <a href="{{ route('seller.products.index', ['status' => $key, 'q' => request('q')]) }}"
                       class="rounded-xl border px-3.5 py-2 text-xs font-semibold transition {{ $status === $key ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('seller.products.index') }}" class="flex gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..." class="input-field py-2 text-xs w-56">
                <button type="submit" class="btn-outline py-2 px-3 text-xs">Cari</button>
            </form>
        </div>

        <div class="card-surface overflow-hidden">
            @if ($products->isEmpty())
                <div class="p-12 text-center">
                    <p class="text-sm font-semibold text-slate-700">Belum ada produk ditemukan.</p>
                    <a href="{{ route('seller.products.create') }}" class="btn-primary mt-4 text-xs">Tambah Produk Pertama</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-3 text-left">Produk</th>
                                <th class="px-6 py-3 text-left">Kategori</th>
                                <th class="px-6 py-3 text-left">Harga</th>
                                <th class="px-6 py-3 text-left">Stok</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($products as $product)
                                @php $pst = $product->statusEnum(); @endphp
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3.5">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-xl object-cover border border-slate-200 shrink-0">
                                            <div class="min-w-0 max-w-xs">
                                                <a href="{{ route('catalog.show', $product) }}" class="font-bold text-slate-900 hover:text-primary truncate block">{{ $product->name }}</a>
                                                <p class="text-xs text-slate-400">Terjual {{ $product->sold_count }}</p>
                                                @if ($product->status === 'rejected' && $product->rejection_reason)
                                                    <p class="text-xs text-rose-600 mt-1">Alasan ditolak: {{ $product->rejection_reason }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $product->category_name }}</td>
                                    <td class="px-6 py-4 font-bold text-primary">{{ $product->formatted_price }}</td>
                                    <td class="px-6 py-4">
                                        <span class="font-semibold {{ $product->quantity <= 5 ? 'text-rose-600' : 'text-slate-700' }}">{{ $product->quantity }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $pst->badgeClass() }}">{{ $pst->label() }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap space-x-3">
                                        <a href="{{ route('seller.products.edit', $product) }}" class="text-xs font-bold text-primary hover:underline">Edit</a>
                                        <form class="inline" action="{{ route('seller.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-100">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
