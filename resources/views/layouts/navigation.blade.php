<header class="bg-white shadow-md">
    <div class="container mx-auto flex items-center justify-between p-4">
        <a href="{{ route('catalog.index') }}" class="text-2xl font-extrabold tracking-tight text-gray-800">ArkanaMarketplace</a>
        
        <div class="flex-1 max-w-xl mx-4">
            <form action="{{ route('search') }}" method="GET" class="flex">
                <input type="text" name="q" placeholder="Search Marketplace" class="w-full p-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-blue-500 text-white p-2 rounded-r-md hover:bg-blue-600">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>

        <nav class="flex items-center space-x-6">
            @guest
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-800">Sign In</a>
                <a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-800">Register</a>
            @else
                <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-gray-800">
                    Welcome, {{ Auth::user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="text-gray-600 hover:text-gray-800">
                        Logout
                    </a>
                </form>
            @endguest
            <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-gray-800 flex items-center">
                <i class="fas fa-shopping-cart text-xl"></i>
                <span class="ml-2">Cart</span>
            </a>
        </nav>
    </div>
    <div class="bg-gray-100 border-t border-gray-200">
        <div class="container mx-auto flex items-center p-2 space-x-6">
            <a href="#" class="text-gray-600 hover:text-gray-800"><i class="fas fa-bars mr-1"></i> All</a>
            <a href="#" class="text-gray-600 hover:text-gray-800">Today's Deals</a>
            <a href="#" class="text-gray-600 hover:text-gray-800">Gift Cards</a>
            @if(Auth::check() && Auth::user()->role == 'admin')
                <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-800">Admin Dashboard</a>
            @elseif(Auth::check() && Auth::user()->role == 'seller')
                <a href="{{ route('seller.dashboard') }}" class="text-gray-600 hover:text-gray-800">Seller Dashboard</a>
                <a href="{{ route('seller.products.create') }}" class="text-gray-600 hover:text-gray-800">Sell on Marketplace</a>
            @elseif(Auth::check() && Auth::user()->role == 'buyer')
                <a href="{{ route('buyer.orders') }}" class="text-gray-600 hover:text-gray-800">My Orders</a>
            @else
                <a href="#" class="text-gray-600 hover:text-gray-800">Sell</a>
            @endif
        </div>
    </div>
</header>
