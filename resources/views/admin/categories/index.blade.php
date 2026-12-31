<x-app-layout title="Manajemen Kategori — Admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-accent">Admin Control Panel</p>
            <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Kategori</h1>
        </div>

        @include('admin.partials.nav')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Create Category Form -->
            <div class="lg:col-span-4">
                <div class="card-surface p-6">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Tambah Kategori Baru</h2>
                    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="cat-name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Kategori *</label>
                            <input id="cat-name" type="text" name="name" required placeholder="Contoh: Kesehatan" class="input-field">
                        </div>
                        <div>
                            <label for="cat-icon" class="block text-xs font-semibold text-slate-700 mb-1">Ikon</label>
                            <select id="cat-icon" name="icon" class="input-field">
                                <option value="tag">Umum (Tag)</option>
                                <option value="cpu">Elektronik (CPU)</option>
                                <option value="shirt">Fashion (Belanja)</option>
                                <option value="trophy">Olahraga (Piala)</option>
                                <option value="home">Rumah Tangga</option>
                                <option value="sparkles">Anak & Gaya Hidup</option>
                                <option value="book">Buku & Hobi</option>
                            </select>
                        </div>
                        <div>
                            <label for="cat-desc" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                            <textarea id="cat-desc" name="description" rows="2" class="input-field"></textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full">Simpan Kategori</button>
                    </form>
                </div>
            </div>

            <!-- Categories List -->
            <div class="lg:col-span-8 card-surface overflow-hidden">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Kategori</th>
                            <th class="px-5 py-3 text-left">Slug</th>
                            <th class="px-5 py-3 text-center">Produk</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($categories as $cat)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary-50 text-primary">
                                            <x-category-icon :icon="$cat->icon" class="w-4 h-4" />
                                        </span>
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $cat->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $cat->description }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $cat->slug }}</td>
                                <td class="px-5 py-3.5 text-center font-bold text-slate-700">{{ $cat->products_count }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
