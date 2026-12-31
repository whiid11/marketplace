<x-app-layout title="Toko Saya">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Toko Saya</h1>
        <div class="card-surface p-6">
            @if ($store)
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $store->name }}</h2>
                        <p class="text-sm text-slate-500">{{ $store->city ?? 'Indonesia' }}</p>
                        @if ($store->description)
                            <p class="text-sm text-slate-600 mt-2">{{ $store->description }}</p>
                        @endif
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('stores.public', $store) }}" class="btn-outline text-xs">Lihat Publik</a>
                        <a href="{{ route('seller.stores.edit', $store) }}" class="btn-primary text-xs">Edit Toko</a>
                    </div>
                </div>
            @else
                <p class="text-sm text-slate-600 mb-4">Anda belum membuat profil toko.</p>
                <a href="{{ route('seller.stores.create') }}" class="btn-primary text-xs">Buat Toko Sekarang</a>
            @endif
        </div>
    </div>
</x-app-layout>
