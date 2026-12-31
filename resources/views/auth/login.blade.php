<x-guest-layout title="Masuk">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-12 bg-gradient-to-br from-primary-800 via-primary to-secondary">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2.5 text-white">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-accent font-extrabold text-xl shadow">A</span>
                    <span class="text-2xl font-extrabold tracking-tight">Arkana<span class="text-teal-300 font-semibold">Marketplace</span></span>
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl p-8 border border-slate-100">
                <h1 class="text-2xl font-extrabold text-slate-900 text-center">Selamat Datang Kembali</h1>
                <p class="text-sm text-slate-500 text-center mt-1 mb-6">Masuk ke akun Arkana Marketplace Anda</p>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                @if (session('error'))
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               placeholder="nama@email.com" class="input-field py-2.5">
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               placeholder="••••••••" class="input-field py-2.5">
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label for="remember_me" class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-primary focus:ring-primary">
                            <span>Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-primary hover:underline">Lupa kata sandi?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-primary w-full py-3">Masuk</button>

                    <p class="text-sm text-center text-slate-500 pt-2">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-bold text-primary hover:underline">Daftar sekarang</a>
                    </p>
                </form>

                <!-- Demo Credentials Helper -->
                <div class="mt-6 pt-5 border-t border-slate-100 text-xs text-slate-500">
                    <p class="font-semibold text-slate-700 mb-1.5">Akun Demo (password: <code class="bg-slate-100 px-1.5 py-0.5 rounded">password</code>):</p>
                    <ul class="space-y-1">
                        <li>Buyer: <span class="font-mono text-slate-700">buyer@example.com</span></li>
                        <li>Seller: <span class="font-mono text-slate-700">seller@example.com</span></li>
                        <li>Admin: <span class="font-mono text-slate-700">admin@example.com</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
