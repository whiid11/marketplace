<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="w-96 h-auto object-cover">
                    <p class="mt-4">{{ $product->description }}</p>
                    <p class="mt-4 text-lg font-semibold">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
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
                            <div class="flex items-center">
<img src="{{ $review->user->photo ? asset('storage/' . $review->user->photo) : 'https://via.placeholder.com/150' }}" alt="{{ $review->user->name }}" class="w-12 h-12 rounded-full object-cover">
                                <div class="ml-4">
                                    <p class="text-lg font-semibold">{{ $review->user->name }}</p>
                                    <div class="flex items-center mt-1">
                                        @for ($i = 0; $i < $review->rating; $i++)
                                            <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <p class="mt-2">{{ $review->comment }}</p>
                        </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
