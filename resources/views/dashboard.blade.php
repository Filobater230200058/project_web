<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-indigo-700 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-indigo-50 to-purple-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <!-- Welcome Card -->
                        <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-500 to-purple-600 shadow-xl transform hover:scale-105 transition duration-300">
                            <div class="px-6 py-8 sm:p-8">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 rounded-full bg-white bg-opacity-20 p-4">
                                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div class="ml-6 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-indigo-100 truncate">Welcome Back</dt>
                                            <dd class="text-xl font-bold text-white mt-1">
                                                {{ Auth::user()->name }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Products Card -->
                        <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600 shadow-xl transform hover:scale-105 transition duration-300">
                            <div class="px-6 py-8 sm:p-8">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 rounded-full bg-white bg-opacity-20 p-4">
                                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                    <div class="ml-6 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-emerald-100 truncate">Total Products</dt>
                                            <dd class="text-xl font-bold text-white mt-1">
                                                {{ \App\Models\Product::count() }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Balance Card (Customer only) -->
                        @if(auth()->user()->role === 'customer')
                        <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-blue-500 to-indigo-600 shadow-xl transform hover:scale-105 transition duration-300">
                            <div class="px-6 py-8 sm:p-8">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 rounded-full bg-white bg-opacity-20 p-4">
                                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-6 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-blue-100 truncate">Your Balance</dt>
                                            <dd class="text-xl font-bold text-white mt-1">
                                                ${{ number_format(auth()->user()->balance, 2) }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Orders Card -->
                        @if(auth()->user()->role === 'admin')
                        <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-rose-500 to-pink-600 shadow-xl transform hover:scale-105 transition duration-300">
                            <div class="px-6 py-8 sm:p-8">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 rounded-full bg-white bg-opacity-20 p-4">
                                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                    </div>
                                    <div class="ml-6 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-rose-100 truncate">Total Orders</dt>
                                            <dd class="text-xl font-bold text-white mt-1">
                                                {{ \App\Models\Order::count() }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <!-- Users Card (Admin only) -->
                        @if(auth()->user()->role === 'admin')
                        <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-blue-500 to-indigo-600 shadow-xl transform hover:scale-105 transition duration-300">
                            <div class="px-6 py-8 sm:p-8">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 rounded-full bg-white bg-opacity-20 p-4">
                                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-6 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-blue-100 truncate">Total Users</dt>
                                            <dd class="text-xl font-bold text-white mt-1">
                                                {{ \App\Models\User::count() }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <!-- Customers Card (Admin only) -->
                        @if(auth()->user()->role === 'admin')
                        <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-purple-500 to-indigo-600 shadow-xl transform hover:scale-105 transition duration-300">
                            <div class="px-6 py-8 sm:p-8">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 rounded-full bg-white bg-opacity-20 p-4">
                                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-6 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-purple-100 truncate">Total Customers</dt>
                                            <dd class="text-xl font-bold text-white mt-1">
                                                {{ \App\Models\User::where('role', 'customer')->count() }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="mt-10">
                        <div class="rounded-2xl bg-gradient-to-r from-indigo-50 to-purple-50 p-8 shadow-lg">
                            <h3 class="text-2xl font-bold text-gray-900 mb-6">Quick Actions</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                <a href="{{ route('products.index') }}" class="flex flex-col items-center justify-center rounded-xl bg-white p-6 shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                                    <div class="rounded-full bg-indigo-100 p-3 mb-3">
                                        <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">View Products</span>
                                </a>
                                
                                @if(auth()->user()->role === 'customer')
                                <a href="{{ route('customer.orders.index') }}" class="flex flex-col items-center justify-center rounded-xl bg-white p-6 shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                                    <div class="rounded-full bg-blue-100 p-3 mb-3">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">My Orders</span>
                                </a>
                                @endif
                                
                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'employee')
                                <a href="{{ route('products.create') }}" class="flex flex-col items-center justify-center rounded-xl bg-white p-6 shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                                    <div class="rounded-full bg-emerald-100 p-3 mb-3">
                                        <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">Add Product</span>
                                </a>
                                @endif
                                
                                @if(auth()->user()->role === 'admin')
                                <a href="{{ route('orders.index') }}" class="flex flex-col items-center justify-center rounded-xl bg-white p-6 shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                                    <div class="rounded-full bg-rose-100 p-3 mb-3">
                                        <svg class="h-6 w-6 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">View Orders</span>
                                </a>
                                
                                <a href="{{ route('users.index') }}" class="flex flex-col items-center justify-center rounded-xl bg-white p-6 shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                                    <div class="rounded-full bg-blue-100 p-3 mb-3">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">Manage Users</span>
                                </a>
                                
                                <a href="{{ route('customers.index') }}" class="flex flex-col items-center justify-center rounded-xl bg-white p-6 shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                                    <div class="rounded-full bg-purple-100 p-3 mb-3">
                                        <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">View Customers</span>
                                </a>
                                @endif
                                
                                <a href="{{ route('profile.edit') }}" class="flex flex-col items-center justify-center rounded-xl bg-white p-6 shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                                    <div class="rounded-full bg-purple-100 p-3 mb-3">
                                        <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">Edit Profile</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>