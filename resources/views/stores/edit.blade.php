<x-app-layout title="Pengaturan Toko">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('seller.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">&larr; Kembali ke Seller Center</a>
                <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Pengaturan Toko</h1>
            </div>
            <a href="{{ route('stores.public', $store) }}" class="btn-outline text-xs">Lihat Halaman Publik</a>
        </div>

        <div class="card-surface p-6 sm:p-8 mt-6">
            <form action="{{ route('seller.stores.update', $store) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Toko *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $store->name) }}" required class="input-field">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="block text-xs font-semibold text-slate-700 mb-1.5">Kota Asal Pengiriman *</label>
                        <input type="text" name="city" id="city" value="{{ old('city', $store->city) }}" required class="input-field">
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor Telepon Toko</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $store->phone) }}" class="input-field">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Toko</label>
                    <textarea name="description" id="description" rows="4" class="input-field">{{ old('description', $store->description) }}</textarea>
                </div>

                <div>
                    <label for="logo" class="block text-xs font-semibold text-slate-700 mb-1.5">Ganti Logo Toko (Opsional)</label>
                    <input type="file" name="logo" id="logo" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary">
                    @if ($store->logo_url)
                        <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="mt-3 h-20 w-20 rounded-xl object-cover border border-slate-200">
                    @endif
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <a href="{{ route('seller.dashboard') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
