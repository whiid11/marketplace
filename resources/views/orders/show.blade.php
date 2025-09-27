<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Order #{{ $order->id }}</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Placed on {{ $order->created_at->format('F j, Y') }}
                    </p>
                    <div class="mt-6">
                        <h4 class="text-md font-medium text-gray-900">Products</h4>
                        <ul class="mt-2 border-t border-b border-gray-200 divide-y divide-gray-200">
                            @foreach ($order->products as $product)
                                <li class="py-4 flex">
                                    @if($product->image)
                                        <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-md object-cover">
                                    @endif
                                    <div class="ml-4 flex-1 flex flex-col">
                                        <div>
                                            <div class="flex justify-between text-base font-medium text-gray-900">
                                                <h3>
                                                    <a href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a>
                                                </h3>
                                                <p class="ml-4">Rp{{ $product->price }}</p>
                                            </div>
                                        </div>
                                        <div class="flex-1 flex items-end justify-between text-sm">
                                            <p class="text-gray-500">Qty {{ $product->pivot->quantity }}</p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mt-6 text-right">
                        <p class="text-lg font-medium text-gray-900">Total: Rp{{ $order->total }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
