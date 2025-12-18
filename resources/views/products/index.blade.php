<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-indigo-700 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    @push('scripts')
    <script>
        function decreaseQuantity(button) {
            const input = button.nextElementSibling;
            let value = parseInt(input.value);
            if (value > 1) {
                input.value = value - 1;
            }
        }

        function increaseQuantity(button) {
            const input = button.previousElementSibling;
            const max = parseInt(input.max);
            let value = parseInt(input.value);
            if (value < max) {
                input.value = value + 1;
            }
        }

        function validateQuantity(input, max) {
            let value = parseInt(input.value);
            if (isNaN(value) || value < 1) {
                input.value = 1;
            } else if (value > max) {
                input.value = max;
            }
        }
    </script>
    @endpush

    <div class="py-12 bg-gradient-to-br from-indigo-50 to-purple-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-6 rounded-2xl bg-green-50 p-5 text-sm text-green-700 border border-green-100 shadow-sm">
                            <div class="flex items-center">
                                <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ session('success') }}
                            </div>
                        </div>
                    @endif

                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'employee')
                    <div class="mb-6 flex justify-end">
                        <a href="{{ route('products.create') }}" class="inline-flex items-center rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transform hover:-translate-y-0.5 transition duration-300">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Add New Product
                        </a>
                    </div>
                    @endif

                    @if($products->count() > 0)
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($products as $product)
                            <div class="overflow-hidden rounded-2xl bg-white shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-1 border border-gray-100">
                                <div class="p-6">
                                    <div class="flex justify-between items-start">
                                        <h3 class="text-xl font-bold text-gray-900">{{ $product->name }}</h3>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                                            ${{ number_format($product->price, 2) }}
                                        </span>
                                    </div>
                                    <p class="mt-3 text-gray-600">{{ $product->description ?? 'No description available.' }}</p>
                                    <div class="mt-3 flex items-center">
                                        <span class="text-sm text-gray-500">Quantity: {{ $product->quantity }}</span>
                                        @if($product->quantity <= 5 && $product->quantity > 0)
                                            <span class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Low stock
                                            </span>
                                        @elseif($product->quantity == 0)
                                            <span class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Out of stock
                                            </span>
                                        @endif
                                    </div>
                                    <div class="mt-6 flex justify-between items-center">
                                        <div class="flex space-x-2">
                                            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'employee')
                                                <a href="{{ route('products.edit', $product) }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 transition">Edit</a>
                                                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-lg bg-red-100 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-200 transition">Delete</button>
                                                </form>
                                            @elseif(auth()->user()->role === 'customer')
                                                @if($product->quantity > 0)
                                                    <form action="{{ route('checkout', $product) }}" method="POST" class="flex items-center space-x-2">
                                                        @csrf
                                                        <div class="flex items-center border border-gray-300 rounded-lg">
                                                            <button type="button" class="px-3 py-1 text-gray-600 bg-gray-100 rounded-l-lg hover:bg-gray-200" onclick="decreaseQuantity(this)">-</button>
                                                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->quantity }}" class="w-16 text-center border-0 focus:ring-0" onchange="validateQuantity(this, {{ $product->quantity }})">
                                                            <button type="button" class="px-3 py-1 text-gray-600 bg-gray-100 rounded-r-lg hover:bg-gray-200" onclick="increaseQuantity(this)">+</button>
                                                        </div>
                                                        <button type="submit" class="rounded-lg bg-gradient-to-r from-emerald-500 to-teal-500 px-4 py-2 text-sm font-medium text-white hover:from-emerald-600 hover:to-teal-600 transition">Buy Now</button>
                                                    </form>
                                                @else
                                                    <button disabled class="rounded-lg bg-gray-300 px-4 py-2 text-sm font-medium text-gray-500 cursor-not-allowed">Out of Stock</button>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-16 rounded-2xl bg-gradient-to-br from-indigo-50 to-purple-50 border-2 border-dashed border-indigo-200">
                        <svg class="mx-auto h-16 w-16 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">No products found</h3>
                        <p class="mt-2 text-gray-500">Get started by creating a new product.</p>
                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'employee')
                        <div class="mt-8">
                            <a href="{{ route('products.create') }}" class="inline-flex items-center rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:from-indigo-700 hover:to-purple-700">
                                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Add New Product
                            </a>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>