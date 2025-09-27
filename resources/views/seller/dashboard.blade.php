<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Seller Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Placeholder for stats -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <h3 class="text-lg font-medium text-gray-900">Total Products</h3>
                    <p class="mt-1 text-3xl font-semibold text-gray-700">{{ $products->count() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <h3 class="text-lg font-medium text-gray-900">Total Sales</h3>
                    <p class="mt-1 text-3xl font-semibold text-gray-700">Rp0</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <h3 class="text-lg font-medium text-gray-900">Open Orders</h3>
                    <p class="mt-1 text-3xl font-semibold text-gray-700">{{ $orders->count() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <h3 class="text-lg font-medium text-gray-900">Store Status</h3>
                    <p class="mt-1 text-3xl font-semibold text-green-500">Active</p>
                </div>
            </div>

            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900">{{ __("Welcome, Seller!") }}</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ __("Here are some quick links to get you started:") }}
                    </p>
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="{{ route('seller.products.index') }}" class="bg-blue-500 text-white p-4 rounded-lg text-center hover:bg-blue-600 transition">
                            {{ __('Manage Products') }}
                        </a>
                        <a href="{{ route('seller.products.create') }}" class="bg-green-500 text-white p-4 rounded-lg text-center hover:bg-green-600 transition">
                            {{ __('Add Product') }}
                        </a>
                        @if (Auth::user()->store)
                            <a href="{{ route('seller.stores.edit', Auth::user()->store) }}" class="bg-purple-500 text-white p-4 rounded-lg text-center hover:bg-purple-600 transition">
                                {{ __('Manage Store') }}
                            </a>
                        @else
                            <a href="{{ route('seller.stores.create') }}" class="bg-purple-500 text-white p-4 rounded-lg text-center hover:bg-purple-600 transition">
                                {{ __('Create Store') }}
                            </a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="bg-gray-700 text-white p-4 rounded-lg text-center hover:bg-gray-800 transition">
                            {{ __('Edit Profile') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
