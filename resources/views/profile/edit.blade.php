<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (session('status'))
                        <div class="mb-4 font-medium text-sm text-green-600">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="border-gray-300 rounded-md shadow-sm mt-1 block w-full" required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="border-gray-300 rounded-md shadow-sm mt-1 block w-full" required>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                            Update Profile
                        </button>
                    </form>

                    <!-- Add Funds Form (Customer only) -->
                    @if(auth()->user()->role === 'customer')
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Add Funds to Your Balance</h3>
                        
                        <div class="bg-blue-50 rounded-lg p-4 mb-4">
                            <p class="text-sm text-blue-700">Current Balance: <span class="font-semibold">${{ number_format($user->balance, 2) }}</span></p>
                        </div>

                        <form method="POST" action="{{ route('profile.addFunds') }}" class="space-y-4">
                            @csrf
                            
                            <div>
                                <label class="block font-medium text-sm text-gray-700 mb-1">Amount to Add</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <input type="number" name="amount" min="1" step="0.01" 
                                           class="border-gray-300 rounded-md shadow-sm pl-7 mt-1 block w-full" 
                                           placeholder="0.00" required>
                                </div>
                                <p class="mt-1 text-sm text-gray-500">Enter the amount you want to add to your balance.</p>
                            </div>

                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                                Add Funds
                            </button>
                        </form>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
