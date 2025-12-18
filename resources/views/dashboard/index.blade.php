<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Profile & Logout -->
            <div class="mb-6">
                <a href="{{ route('profile.edit') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Edit Profile</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Logout</button>
                </form>
            </div>

            <!-- Flash Message -->
            @if(session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Admin Buttons -->
            @if(auth()->user()->role === 'admin')
                <div class="mb-4">
                    <a href="{{ route('products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">Add Product</a>
                    <a href="{{ route('orders.index') }}" class="bg-purple-600 text-white px-4 py-2 rounded">View Orders</a>
                </div>
            @endif

            <!-- Products Grid -->
            <div class="row">
                @foreach($products as $product)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">${{ $product->price }}</p>
                                <p class="card-text">{{ $product->description }}</p>
                            </div>
                            <div class="card-footer">
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @elseif(auth()->user()->role === 'customer')
                                    <form action="{{ route('checkout', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Buy</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($products->count() === 0)
                <p>No products available.</p>
            @endif

        </div>
    </div>
</x-app-layout>
