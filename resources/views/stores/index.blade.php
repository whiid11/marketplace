<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Store') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if ($store)
                        <p class="mb-4">Welcome to your store, {{ $store->name }}.</p>
                        <a href="{{ route('seller.stores.edit', $store) }}" class="text-indigo-600 hover:text-indigo-900">Edit Store</a>
                    @else
                        <p class="mb-4">You don't have a store yet.</p>
                        <a href="{{ route('seller.stores.create') }}" class="text-indigo-600 hover:text-indigo-900">Create a Store</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
