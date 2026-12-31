<x-app-layout title="Manajemen Pengguna — Admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-accent">Admin Control Panel</p>
            <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Pengguna</h1>
        </div>

        @include('admin.partials.nav')

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                @foreach (['all' => 'Semua', 'buyer' => 'Buyer', 'seller' => 'Seller', 'admin' => 'Admin'] as $key => $label)
                    <a href="{{ route('admin.users.index', ['role' => $key, 'q' => request('q')]) }}"
                       class="rounded-xl border px-3.5 py-2 text-xs font-semibold transition {{ $role === $key ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
                <input type="hidden" name="role" value="{{ $role }}">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="input-field py-2 text-xs w-56">
                <button type="submit" class="btn-outline py-2 px-3 text-xs">Cari</button>
            </form>
        </div>

        <div class="card-surface overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Pengguna</th>
                            <th class="px-5 py-3 text-left">Aktivitas</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-right">Peran & Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $u)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="h-10 w-10 rounded-full object-cover border border-slate-200">
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $u->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $u->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600">
                                    <p>{{ $u->orders_count }} pesanan • {{ $u->products_count }} produk</p>
                                    @if ($u->store)
                                        <p class="text-primary font-semibold">Toko: {{ $u->store->name }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $u->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    @if ($u->id === Auth::id())
                                        <span class="text-xs font-semibold text-slate-400">Akun Anda (Admin)</span>
                                    @else
                                        <div class="inline-flex items-center gap-2">
                                            <form action="{{ route('admin.users.updateRole', $u) }}" method="POST" class="inline-flex items-center gap-1.5">
                                                @csrf @method('PATCH')
                                                <select name="role" class="input-field py-1.5 text-xs w-28">
                                                    <option value="buyer" @selected($u->role === 'buyer')>Buyer</option>
                                                    <option value="seller" @selected($u->role === 'seller')>Seller</option>
                                                    <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                                </select>
                                                <button type="submit" class="btn-outline py-1.5 px-2.5 text-xs">Ubah</button>
                                            </form>
                                            <form action="{{ route('admin.users.toggleStatus', $u) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-bold {{ $u->is_active ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                                    {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
