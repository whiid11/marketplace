<x-app-layout title="Edit Produk">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('seller.products.index') }}" class="text-xs font-semibold text-primary hover:underline">&larr; Kembali ke Produk Saya</a>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Edit Produk</h1>

        @if ($product->status === 'rejected' && $product->rejection_reason)
            <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <strong>Produk Ditolak Admin:</strong> {{ $product->rejection_reason }}. Memperbarui produk ini akan mengajukannya kembali untuk moderasi.
            </div>
        @endif

        <div class="card-surface p-6 sm:p-8 mt-6">
            <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Produk *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required class="input-field">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori *</label>
                    <select name="category_id" id="category_id" required class="input-field">
                        <option value="">Pilih kategori produk</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="price" class="block text-xs font-semibold text-slate-700 mb-1.5">Harga (Rp) *</label>
                        <input type="number" name="price" id="price" value="{{ old('price', (int) round((float) $product->price)) }}" min="100" step="1" required class="input-field">
                    </div>
                    <div>
                        <label for="quantity" class="block text-xs font-semibold text-slate-700 mb-1.5">Stok *</label>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $product->quantity) }}" min="0" required class="input-field">
                    </div>
                    <div>
                        <label for="weight_grams" class="block text-xs font-semibold text-slate-700 mb-1.5">Berat (gram)</label>
                        <input type="number" name="weight_grams" id="weight_grams" value="{{ old('weight_grams', $product->weight_grams) }}" min="10" class="input-field">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Produk *</label>
                    <textarea name="description" id="description" rows="5" required class="input-field">{{ old('description', $product->description) }}</textarea>
                </div>

                <div>
                    <label for="image" class="block text-xs font-semibold text-slate-700 mb-1.5">Ganti Foto Produk (Opsional — JPG, PNG, WebP)</label>
                    <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary hover:file:bg-primary-100">
                    @if ($product->image)
                        <div class="mt-3">
                            <p class="text-xs text-slate-500 mb-1.5">Foto saat ini:</p>
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-28 w-28 rounded-xl object-cover border border-slate-200">
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('seller.products.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
