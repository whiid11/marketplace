<x-app-layout title="Checkout">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
         x-data="{
            subtotal: {{ (float) $subtotal }},
            threshold: {{ (float) $freeShippingThreshold }},
            shippingMethod: '{{ old('shipping_method', 'regular') }}',
            shippingCosts: { regular: 15000, express: 30000, instant: 50000 },
            voucherInput: '{{ old('voucher_code', '') }}',
            appliedVoucher: '',
            discount: 0,
            voucherMessage: '',
            voucherValid: false,
            voucherLoading: false,
            get shippingCost() {
                if (this.shippingMethod === 'regular' && this.subtotal >= this.threshold) return 0;
                return this.shippingCosts[this.shippingMethod] ?? 15000;
            },
            get grandTotal() {
                return Math.max(0, this.subtotal - this.discount + this.shippingCost);
            },
            formatRp(val) {
                return 'Rp ' + Math.round(val).toLocaleString('id-ID');
            },
            async checkVoucher() {
                if (!this.voucherInput.trim()) return;
                this.voucherLoading = true;
                this.voucherMessage = '';
                try {
                    const res = await window.axios.post('{{ route('checkout.voucher') }}', {
                        voucher_code: this.voucherInput.trim()
                    });
                    this.discount = parseFloat(res.data.discount || 0);
                    this.appliedVoucher = res.data.code;
                    this.voucherValid = true;
                    this.voucherMessage = res.data.message;
                } catch (err) {
                    this.discount = 0;
                    this.appliedVoucher = '';
                    this.voucherValid = false;
                    this.voucherMessage = err.response?.data?.message || 'Kode voucher tidak valid.';
                } finally {
                    this.voucherLoading = false;
                }
            }
         }">
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Checkout Pesanan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Lengkapi alamat pengiriman dan pilih metode pembayaran Anda</p>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf
            <input type="hidden" name="voucher_code" :value="appliedVoucher || voucherInput">

            <!-- Left Column: Address, Shipping, Payment -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Shipping Address -->
                <div class="card-surface p-6">
                    <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">1</span>
                        Alamat Pengiriman
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="recipient_name" class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Penerima *</label>
                            <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" required class="input-field">
                        </div>
                        <div>
                            <label for="recipient_phone" class="block text-xs font-semibold text-slate-600 mb-1.5">Nomor Telepon / WhatsApp *</label>
                            <input id="recipient_phone" type="text" name="recipient_phone" value="{{ old('recipient_phone', $user->phone) }}" required placeholder="08xxxxxxxxxx" class="input-field">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="shipping_address" class="block text-xs font-semibold text-slate-600 mb-1.5">Alamat Lengkap *</label>
                            <textarea id="shipping_address" name="shipping_address" rows="3" required placeholder="Nama jalan, nomor rumah, RT/RW, patokan..." class="input-field">{{ old('shipping_address', $user->address) }}</textarea>
                        </div>
                        <div>
                            <label for="shipping_city" class="block text-xs font-semibold text-slate-600 mb-1.5">Kota / Kabupaten *</label>
                            <input id="shipping_city" type="text" name="shipping_city" value="{{ old('shipping_city', $user->city) }}" required placeholder="Contoh: Jakarta Selatan" class="input-field">
                        </div>
                        <div>
                            <label for="shipping_postal_code" class="block text-xs font-semibold text-slate-600 mb-1.5">Kode Pos</label>
                            <input id="shipping_postal_code" type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->postal_code) }}" placeholder="12345" class="input-field">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan untuk Penjual / Kurir (Opsional)</label>
                            <input id="notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Tolong bungkus bubble wrap ekstra" class="input-field">
                        </div>
                    </div>
                </div>

                <!-- Shipping Method -->
                <div class="card-surface p-6">
                    <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">2</span>
                        Pilih Pengiriman
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach ($shippingOptions as $key => $opt)
                            @php $isFree = ($key === 'regular' && $subtotal >= $freeShippingThreshold); @endphp
                            <label class="relative cursor-pointer rounded-xl border p-4 transition"
                                   :class="shippingMethod === '{{ $key }}' ? 'border-primary bg-primary-50/50 ring-2 ring-primary/20' : 'border-slate-200 hover:border-slate-300'">
                                <input type="radio" name="shipping_method" value="{{ $key }}" x-model="shippingMethod" class="sr-only">
                                <p class="text-sm font-bold text-slate-900">{{ $opt['label'] }}</p>
                                <p class="mt-1 text-sm font-extrabold {{ $isFree ? 'text-accent' : 'text-primary' }}">
                                    {{ $isFree ? 'GRATIS' : \App\Support\Money::format($opt['cost']) }}
                                </p>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card-surface p-6">
                    <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">3</span>
                        Metode Pembayaran
                    </h2>

                    <div class="space-y-3">
                        @foreach ($paymentMethods as $method)
                            @if ($method === \App\Enums\PaymentMethod::STRIPE && ! $stripeEnabled)
                                @continue
                            @endif
                            <label class="flex items-start gap-3.5 rounded-xl border border-slate-200 p-4 cursor-pointer hover:border-primary/50 transition has-[:checked]:border-primary has-[:checked]:bg-primary-50/40">
                                <input type="radio" name="payment_method" value="{{ $method->value }}"
                                       @checked(old('payment_method', 'bank_transfer') === $method->value)
                                       class="mt-1 text-primary focus:ring-primary">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $method->label() }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $method->description() }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Summary & Voucher -->
            <div class="lg:col-span-4">
                <div class="card-surface p-6 sticky top-24 space-y-5">
                    <h2 class="text-base font-bold text-slate-900">Ringkasan Pesanan ({{ $total_quantity }} item)</h2>

                    <div class="max-h-60 overflow-y-auto divide-y divide-slate-100 pr-1">
                        @foreach ($items as $item)
                            <div class="py-2.5 flex items-center gap-3">
                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-12 w-12 rounded-lg object-cover border border-slate-200 shrink-0">
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-slate-800 truncate">{{ $item->product->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->quantity }} × {{ $item->product->formatted_price }}</p>
                                </div>
                                <p class="text-xs font-bold text-slate-800 shrink-0">{{ \App\Support\Money::format($item->subtotal) }}</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Voucher Input -->
                    <div class="pt-4 border-t border-slate-100">
                        <label for="voucher_input" class="block text-xs font-semibold text-slate-600 mb-1.5">Kode Voucher Promo</label>
                        <div class="flex gap-2">
                            <input id="voucher_input" type="text" x-model="voucherInput" placeholder="Contoh: ARKANA10"
                                   class="input-field uppercase text-xs flex-1">
                            <button type="button" @click="checkVoucher()" :disabled="voucherLoading"
                                    class="btn-outline py-2 px-3.5 text-xs shrink-0">
                                <span x-show="!voucherLoading">Pakai</span>
                                <span x-show="voucherLoading" x-cloak>...</span>
                            </button>
                        </div>
                        <p x-show="voucherMessage" x-text="voucherMessage"
                           :class="voucherValid ? 'text-emerald-600' : 'text-rose-600'"
                           class="mt-1.5 text-xs font-medium"></p>

                        @if ($availableVouchers->isNotEmpty())
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                @foreach ($availableVouchers as $v)
                                    <button type="button" @click="voucherInput = '{{ $v->code }}'; checkVoucher()"
                                            class="rounded-md bg-primary-50 border border-primary-100 px-2 py-0.5 text-[11px] font-bold text-primary hover:bg-primary hover:text-white transition">
                                        {{ $v->code }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Price Breakdown -->
                    <div class="pt-4 border-t border-slate-100 space-y-2 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal Produk</span>
                            <span class="font-semibold text-slate-800" x-text="formatRp(subtotal)"></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Ongkos Kirim</span>
                            <span class="font-semibold" :class="shippingCost === 0 ? 'text-accent' : 'text-slate-800'"
                                  x-text="shippingCost === 0 ? 'GRATIS' : formatRp(shippingCost)"></span>
                        </div>
                        <div x-show="discount > 0" class="flex justify-between text-emerald-700">
                            <span>Diskon Voucher</span>
                            <span class="font-bold" x-text="'-' + formatRp(discount)"></span>
                        </div>
                        <div class="flex justify-between text-lg font-extrabold text-slate-900 pt-3 border-t border-slate-200">
                            <span>Total Bayar</span>
                            <span class="text-primary" x-text="formatRp(grandTotal)"></span>
                        </div>
                    </div>

                    <button type="submit" class="btn-accent w-full py-3.5 text-sm">
                        Buat Pesanan Sekarang
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
