<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>
    <div class="container mx-auto py-12">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold text-primary mb-6">Order Summary</h2>
            <div class="border-b border-gray-200">
                @php $total = 0 @endphp
                @if(session('cart'))
                    @foreach(session('cart') as $id => $details)
                        @php $total += $details['price'] * $details['quantity'] @endphp
                        <div class="flex justify-between items-center py-4">
                            <div>
                                <p class="font-semibold">{{ $details['name'] }}</p>
                                <p class="text-sm text-gray-600">Quantity: {{ $details['quantity'] }}</p>
                            </div>
                            <p class="font-semibold">Rp{{ number_format($details['price'] * $details['quantity'], 2) }}</p>
                        </div>
                    @endforeach
                @endif
            </div>
            <div class="flex justify-between items-center mt-6">
                <p class="text-xl font-bold">Total</p>
                <p class="text-xl font-bold">Rp{{ number_format($total, 2) }}</p>
            </div>
            <form action="{{ route('checkout.store') }}" method="POST" class="mt-8">
                @csrf
                <button type="submit" class="w-full bg-primary text-white py-3 rounded-md hover:bg-secondary transition-colors">
                    Place Order
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
