<x-app-layout title="Tambah Produk Baru">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('seller.products.index') }}" class="text-xs font-semibold text-primary hover:underline">&larr; Kembali ke Produk Saya</a>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Tambah Produk Baru</h1>
        <p class="text-sm text-slate-500 mt-0.5">Produk baru akan ditinjau oleh admin sebelum tayang di katalog publik.</p>

        <div class="card-surface p-6 sm:p-8 mt-6">
            <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Produk *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Headphone Wireless Noise Cancelling" class="input-field">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori *</label>
                    <select name="category_id" id="category_id" required class="input-field">
                        <option value="">Pilih kategori produk</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="price" class="block text-xs font-semibold text-slate-700 mb-1.5">Harga (Rp) *</label>
                        <input type="number" name="price" id="price" value="{{ old('price') }}" min="100" step="1" required placeholder="150000" class="input-field">
                    </div>
                    <div>
                        <label for="quantity" class="block text-xs font-semibold text-slate-700 mb-1.5">Stok Awal *</label>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 10) }}" min="0" required class="input-field">
                    </div>
                    <div>
                        <label for="weight_grams" class="block text-xs font-semibold text-slate-700 mb-1.5">Berat (gram)</label>
                        <input type="number" name="weight_grams" id="weight_grams" value="{{ old('weight_grams', 500) }}" min="10" class="input-field">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Produk *</label>
                    <textarea name="description" id="description" rows="5" required placeholder="Jelaskan spesifikasi, bahan, ukuran, dan garansi produk secara detail..." class="input-field">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="image" class="block text-xs font-semibold text-slate-700 mb-1.5">Foto Produk (JPG, PNG, WebP — maks. 4MB)</label>
                    <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary hover:file:bg-primary-100">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('seller.products.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
