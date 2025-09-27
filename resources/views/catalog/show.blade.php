<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>
    <div class="container mx-auto py-12">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/2">
                    @if($product->image)
                        <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center">
                    @endif
                </div>
                <div class="md:w-1/2 p-8">
                    <h1 class="text-3xl font-bold text-primary">{{ $product->name }}</h1>
                    <p class="text-sm text-gray-600 mt-2">Stock: {{ $product->quantity }}</p>
                    <p class="text-2xl text-gray-800">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="mt-4 text-gray-600">{{ $product->description }}</p>
                    <div class="mt-6">
                        <form action="{{ route('cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="w-full bg-primary text-white py-3 rounded-md hover:bg-secondary transition-colors">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8">
            <h3 class="text-2xl font-semibold">Reviews</h3>
            @auth
                <div class="mt-4">
                    <form action="{{ route('reviews.store', $product) }}" method="POST">
                        @csrf
                        <div class="mt-4">
                            <label for="rating" class="block font-medium text-sm text-gray-700">Rating</label>
                            <select name="rating" id="rating" class="block mt-1 w-full">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>
                        <div class="mt-4">
                            <label for="comment" class="block font-medium text-sm text-gray-700">Comment</label>
                            <textarea name="comment" id="comment" rows="4" class="block mt-1 w-full"></textarea>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Submit Review
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <p class="mt-4">You must be logged in to leave a review.</p>
            @endauth

            <div class="mt-8">
                @foreach ($product->reviews as $review)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-4">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <p class="text-lg font-semibold">{{ $review->user->name }}</p>
                            <div class="flex items-center mt-2">
                                @for ($i = 0; $i < $review->rating; $i++)
                                    <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                    </svg>
                                @endfor
                            </div>
                            <p class="mt-2">{{ $review->comment }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
