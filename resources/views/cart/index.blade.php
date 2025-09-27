<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>
    <div class="container mx-auto py-12">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="min-w-full">
                <thead class="bg-secondary">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Subtotal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider"></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php $total = 0 @endphp
                    @if(session('cart'))
                        @foreach(session('cart') as $id => $details)
                            @php $total += $details['price'] * $details['quantity'] @endphp
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            @if($details['image'])
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('images/' . $details['image']) }}" alt="">
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $details['name'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">Rp{{ number_format($details['price'], 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="number" value="{{ $details['quantity'] }}" class="w-20 text-center border-gray-300 rounded-md quantity-input" min="1" data-id="{{ $id }}">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">Rp{{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-red-600 hover:text-red-900 remove-from-cart" data-id="{{ $id }}">Remove</a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            <div class="p-6 bg-gray-50 flex justify-between items-center">
                <div class="text-lg font-semibold">
                    Total: Rp{{ number_format($total, 0, ',', '.') }}
                </div>
                <a href="{{ route('checkout.index') }}" class="bg-primary text-white py-2 px-6 rounded-md hover:bg-secondary transition-colors">
                    Checkout
                </a>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const quantityInputs = document.querySelectorAll('.quantity-input');
            const removeButtons = document.querySelectorAll('.remove-from-cart');

            quantityInputs.forEach(input => {
                input.addEventListener('change', function () {
                    const productId = this.dataset.id;
                    const quantity = this.value;

                    axios.post(`/cart/update/${productId}`, {
                        quantity: quantity,
                        _token: '{{ csrf_token() }}'
                    }).then(response => {
                        if (response.data.success) {
                            window.location.reload();
                        }
                    }).catch(error => {
                        console.error(error);
                    });
                });
            });

            removeButtons.forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const productId = this.dataset.id;

                    axios.delete(`/cart/remove/${productId}`, {
                        _token: '{{ csrf_token() }}'
                    }).then(response => {
                        if (response.data.success) {
                            window.location.reload();
                        }
                    }).catch(error => {
                        console.error(error);
                    });
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
