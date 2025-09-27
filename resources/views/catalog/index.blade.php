<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Marketplace</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    @include('layouts.navigation')

<main class="container mx-auto py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Our Products</h1>
        <div class="flex items-center space-x-4">
            <label for="sort" class="text-gray-600">Sort by:</label>
            <select id="sort" name="sort" class="border border-gray-300 rounded-md p-2">
                <option value="latest">Latest</option>
                <option value="price-asc">Price: Low to High</option>
                <option value="price-desc">Price: High to Low</option>
            </select>
        </div>
    </div>

    @foreach ($products as $category => $items)
        <h2 class="text-2xl font-bold text-gray-800 mt-8 mb-4">{{ $category }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8">
            @foreach ($items as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden transform transition-transform hover:-translate-y-2 hover:shadow-xl">
                    <a href="{{ route('catalog.show', $product) }}">
                        <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-56 object-cover">
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-900 h-16 overflow-hidden">{{ $product->name }}</h3>
                            @if ($product->store)
                                <p class="text-sm text-gray-600">{{ $product->store->name }}</p>
                            @endif
                            <div class="flex items-center mt-2">
                                <div class="text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <span class="text-gray-600 ml-2">(120)</span>
                            </div>
                            <div class="flex justify-between items-center mt-4">
                                <div>
                                    <p class="text-sm text-gray-600">Stock: {{ $product->quantity }}</p>
                                    <p class="text-xl font-bold text-red-600">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                                <button class="bg-blue-500 text-white px-4 py-2 rounded-full hover:bg-blue-600">Buy</button>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endforeach

    <div class="text-center mt-12">
        <button class="bg-gray-800 text-white px-6 py-3 rounded-full hover:bg-gray-700">Load More</button>
    </div>
</main>
</body>
</html>
