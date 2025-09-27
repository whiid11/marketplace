<x-guest-layout>
    <div class="flex flex-col items-center justify-center min-h-screen bg-gradient-to-br from-indigo-200 via-purple-200 to-pink-200 px-6 py-8">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="/" class="inline-flex items-center text-2xl font-semibold">
                    <span class="text-4xl font-extrabold tracking-tight text-white" style="text-shadow: 1px 1px 3px rgba(0,0,0,0.2);">Arkana Marketplace</span>
                </a>
            </div>
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-2xl p-10 border border-gray-200/50">
                <h1 class="text-3xl font-bold text-gray-800 mb-2 text-center">
                    Create an Account
                </h1>
                <p class="text-sm text-gray-600 mb-8 text-center">
                    Join us! Please fill out the form to register.
                </p>
                <form class="space-y-6" method="POST" action="{{ route('register') }}">
                    @csrf
                    <div>
                        <label for="name" class="block mb-2 text-sm font-semibold text-gray-700">Full Name</label>
                        <input type="text" name="name" id="name" class="w-full px-4 py-3 border border-gray-300 bg-white/70 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300" placeholder="John Doe" required>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <label for="email" class="block mb-2 text-sm font-semibold text-gray-700">Email Address</label>
                        <input type="email" name="email" id="email" class="w-full px-4 py-3 border border-gray-300 bg-white/70 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300" placeholder="you@example.com" required>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div>
                        <label for="password" class="block mb-2 text-sm font-semibold text-gray-700">Password</label>
                        <input type="password" name="password" id="password" class="w-full px-4 py-3 border border-gray-300 bg-white/70 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300" placeholder="••••••••" required>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <div>
                        <label for="password_confirmation" class="block mb-2 text-sm font-semibold text-gray-700">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-3 border border-gray-300 bg-white/70 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300" placeholder="••••••••" required>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                    <div>
                        <label for="role" class="block mb-2 text-sm font-semibold text-gray-700">Role</label>
                        <select id="role" name="role" class="w-full px-4 py-3 border border-gray-300 bg-white/70 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300">
                            <option value="buyer">Buyer</option>
                            <option value="seller">Seller</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full py-3 text-md font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg hover:from-indigo-700 hover:to-purple-700 focus:ring-4 focus:outline-none focus:ring-indigo-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-300">
                        Create Account
                    </button>
                    <p class="text-sm text-center text-gray-500 pt-4">
                        Already have an account? <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline">Login here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
