<x-app-layout title="Profil & Alamat">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="card-surface p-6 flex items-center gap-5">
            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}"
                 class="h-20 w-20 rounded-2xl object-cover border border-slate-200 shadow-xs">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">{{ Auth::user()->name }}</h1>
                <p class="text-sm text-slate-500">{{ Auth::user()->email }}</p>
                <span class="mt-1.5 inline-flex rounded-full bg-primary-50 px-2.5 py-0.5 text-xs font-bold uppercase text-primary">
                    {{ Auth::user()->role }}
                </span>
            </div>
        </div>

        <div class="card-surface p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="card-surface p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-photo-form')
            </div>
        </div>

        <div class="card-surface p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="card-surface p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
