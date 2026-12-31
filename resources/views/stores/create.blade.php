<x-app-layout title="Buat Toko">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('seller.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">&larr; Kembali ke Seller Center</a>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Buka Toko di Arkana</h1>
        <p class="text-sm text-slate-500 mt-0.5">Lengkapi identitas toko Anda agar pembeli mudah menemukan produk Anda.</p>

        <div class="card-surface p-6 sm:p-8 mt-6">
            <form action="{{ route('seller.stores.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Toko *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Arkana Gadget Official" class="input-field">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="block text-xs font-semibold text-slate-700 mb-1.5">Kota Asal Pengiriman *</label>
                        <input type="text" name="city" id="city" value="{{ old('city') }}" required placeholder="Contoh: Bandung" class="input-field">
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor Telepon Toko</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="input-field">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Toko</label>
                    <textarea name="description" id="description" rows="4" placeholder="Ceritakan produk unggulan dan jam operasional toko Anda..." class="input-field">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="logo" class="block text-xs font-semibold text-slate-700 mb-1.5">Logo Toko (JPG, PNG, WebP — maks. 2MB)</label>
                    <input type="file" name="logo" id="logo" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary">
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="btn-primary">Buat Toko Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
