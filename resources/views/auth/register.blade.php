<x-guest-layout title="Daftar Akun">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-12 bg-gradient-to-br from-primary-800 via-primary to-secondary">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2.5 text-white">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-accent font-extrabold text-xl shadow">A</span>
                    <span class="text-2xl font-extrabold tracking-tight">Arkana<span class="text-teal-300 font-semibold">Marketplace</span></span>
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl p-8 border border-slate-100">
                <h1 class="text-2xl font-extrabold text-slate-900 text-center">Buat Akun Baru</h1>
                <p class="text-sm text-slate-500 text-center mt-1 mb-6">Bergabung sebagai Pembeli atau Penjual di Arkana</p>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama lengkap Anda" class="input-field py-2.5">
                        <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="input-field py-2.5">
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-semibold text-slate-700 mb-1.5">Daftar Sebagai</label>
                        <select id="role" name="role" class="input-field py-2.5" required>
                            <option value="buyer" @selected(old('role', 'buyer') === 'buyer')>Pembeli (Buyer)</option>
                            <option value="seller" @selected(old('role') === 'seller')>Penjual / Buka Toko (Seller)</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                        <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter" class="input-field py-2.5">
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi kata sandi" class="input-field py-2.5">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                    </div>

                    <button type="submit" class="btn-primary w-full py-3 mt-2">Buat Akun</button>

                    <p class="text-sm text-center text-slate-500 pt-2">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-bold text-primary hover:underline">Masuk di sini</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
