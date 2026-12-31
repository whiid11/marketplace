<x-app-layout title="Manajemen Voucher — Admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-accent">Admin Control Panel</p>
            <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Voucher Promo</h1>
        </div>

        @include('admin.partials.nav')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Create Voucher Form -->
            <div class="lg:col-span-4">
                <div class="card-surface p-6">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Buat Voucher Baru</h2>
                    <form action="{{ route('admin.vouchers.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Voucher *</label>
                            <input type="text" name="code" required placeholder="PROMO2026" class="input-field uppercase">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Promo *</label>
                            <input type="text" name="name" required placeholder="Diskon Akhir Tahun" class="input-field">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe *</label>
                                <select name="type" class="input-field">
                                    <option value="percentage">Persentase (%)</option>
                                    <option value="fixed">Nominal (Rp)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai *</label>
                                <input type="number" name="value" min="1" required placeholder="10 atau 25000" class="input-field">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Min. Belanja (Rp)</label>
                                <input type="number" name="min_purchase" min="0" value="0" class="input-field">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Maks. Diskon (Rp)</label>
                                <input type="number" name="max_discount" min="0" placeholder="Opsional" class="input-field">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Pakai</label>
                                <input type="number" name="usage_limit" min="1" placeholder="Tak terbatas" class="input-field">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Kedaluwarsa</label>
                                <input type="date" name="expires_at" class="input-field">
                            </div>
                        </div>
                        <button type="submit" class="btn-primary w-full">Buat Voucher</button>
                    </form>
                </div>
            </div>

            <!-- Vouchers List -->
            <div class="lg:col-span-8 card-surface overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3 text-left">Kode & Nama</th>
                                <th class="px-5 py-3 text-left">Potongan</th>
                                <th class="px-5 py-3 text-left">Penggunaan</th>
                                <th class="px-5 py-3 text-left">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($vouchers as $voucher)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-5 py-3.5">
                                        <p class="font-mono font-extrabold text-primary">{{ $voucher->code }}</p>
                                        <p class="text-xs text-slate-500">{{ $voucher->name }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs">
                                        <p class="font-bold text-slate-800">
                                            {{ $voucher->type === 'percentage' ? ((float) $voucher->value).'%' : \App\Support\Money::format($voucher->value) }}
                                        </p>
                                        <p class="text-slate-400">Min. {{ \App\Support\Money::format($voucher->min_purchase) }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-slate-600">
                                        {{ $voucher->used_count }} / {{ $voucher->usage_limit ?? '∞' }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $voucher->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right space-x-2">
                                        <form class="inline" action="{{ route('admin.vouchers.toggle', $voucher) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="text-xs font-bold text-primary hover:underline">{{ $voucher->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                        <form class="inline" action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST" onsubmit="return confirm('Hapus voucher ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada voucher promo.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
