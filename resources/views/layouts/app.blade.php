@props(['title' => null, 'description' => 'Arkana Marketplace — Belanja aman produk pilihan dari toko terpercaya di seluruh Indonesia.'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description }}">

    <title>{{ $title ? $title.' — '.config('app.name', 'Arkana Marketplace') : config('app.name', 'Arkana Marketplace') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-surface text-slate-800 antialiased flex flex-col min-h-screen">
    @include('layouts.navigation')

    <!-- Global Flash Notifications -->
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
        @foreach (['success' => ['bg-emerald-50 border-emerald-200 text-emerald-800', 'Berhasil'], 'error' => ['bg-rose-50 border-rose-200 text-rose-800', 'Perhatian'], 'info' => ['bg-sky-50 border-sky-200 text-sky-800', 'Informasi']] as $key => [$classes, $label])
            @if (session($key))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mt-4 flex items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm {{ $classes }}" role="alert">
                    <div class="flex items-center gap-2.5">
                        <span class="font-semibold">{{ $label }}:</span>
                        <span>{{ session($key) }}</span>
                    </div>
                    <button type="button" @click="show = false" class="opacity-60 hover:opacity-100 transition" aria-label="Tutup notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
        @endforeach

        @if ($errors->any())
            <div x-data="{ show: true }" x-show="show"
                 class="mt-4 flex items-start justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                <div>
                    <p class="font-semibold mb-1">Mohon periksa kembali data yang dimasukkan:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" @click="show = false" class="opacity-60 hover:opacity-100" aria-label="Tutup error">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
    </div>

    @isset($header)
        <div class="bg-white border-b border-slate-200/80">
            <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </div>
    @endisset

    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Marketplace Footer -->
    <footer class="mt-16 bg-primary-800 text-slate-300 border-t border-primary-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2.5 text-white">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-accent text-white font-extrabold text-lg">A</span>
                        <span class="text-xl font-extrabold tracking-tight">Arkana<span class="text-teal-300 font-semibold">Marketplace</span></span>
                    </a>
                    <p class="mt-3 text-sm text-slate-400 max-w-md leading-relaxed">
                        Platform belanja online multi-toko terpercaya di Indonesia. Temukan produk pilihan bergaransi dengan pembayaran aman, pengiriman cepat, dan ulasan pembeli terverifikasi.
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-3">Belanja</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-white transition">Semua Produk</a></li>
                        <li><a href="{{ route('catalog.index', ['sort' => 'popular']) }}" class="hover:text-white transition">Produk Terlaris</a></li>
                        <li><a href="{{ route('catalog.index', ['sort' => 'latest']) }}" class="hover:text-white transition">Produk Terbaru</a></li>
                        @auth
                            <li><a href="{{ route('wishlist.index') }}" class="hover:text-white transition">Wishlist Saya</a></li>
                            <li><a href="{{ route('orders.index') }}" class="hover:text-white transition">Lacak Pesanan</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-3">Jualan & Akun</h3>
                    <ul class="space-y-2 text-sm">
                        @guest
                            <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar Jadi Penjual</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk ke Akun</a></li>
                        @else
                            <li><a href="{{ route('dashboard') }}" class="hover:text-white transition">Dashboard Saya</a></li>
                            <li><a href="{{ route('profile.edit') }}" class="hover:text-white transition">Pengaturan Profil</a></li>
                        @endguest
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Arkana Marketplace. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-4">
                    <span>Pembayaran Aman: Transfer Bank • QRIS • COD • Stripe</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
