<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-18">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <div class="h-10 w-10 rounded-lg bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="ml-3 text-xl font-bold text-gray-900">Store</div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ml-12 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-300">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-300">
                        {{ __('Products') }}
                    </x-nav-link>
                    
                    @if(auth()->user()->role === 'customer')
                    <x-nav-link :href="route('customer.orders.index')" :active="request()->routeIs('customer.orders.*')" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-300">
                        {{ __('My Orders') }}
                    </x-nav-link>
                    @endif
                    
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'employee')
                    <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-300">
                        {{ __('Orders') }}
                    </x-nav-link>
                    @endif
                    
                    @if(auth()->user()->role === 'admin')
                    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-300">
                        {{ __('Users') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-300">
                        {{ __('Customers') }}
                    </x-nav-link>
                    @endif
                    
                    <x-nav-link :href="route('security.index')" :active="request()->routeIs('security.*')" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-300">
                        {{ __('Security') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Balance Display for Customers -->
            @if(auth()->user()->role === 'customer')
            <div class="hidden sm:flex sm:items-center">
                <div class="inline-flex items-center px-4 py-2 border border-transparent text-sm leading-4 font-medium rounded-xl text-white bg-gradient-to-r from-blue-500 to-indigo-600 shadow-md mr-4">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Balance: ${{ number_format(auth()->user()->balance, 2) }}</span>
                </div>
            </div>
            @endif

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm leading-4 font-medium rounded-xl text-gray-700 bg-gray-100 hover:bg-gray-200 focus:outline-none transition duration-300">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center mr-2">
                                    <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div>{{ Auth::user()->name }}</div>
                            </div>

                            <div class="ml-2">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 transition duration-300">
                            <svg class="h-5 w-5 text-gray-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-red-50 transition duration-300">
                                <svg class="h-5 w-5 text-gray-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-900 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-300">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-300">
                {{ __('Products') }}
            </x-responsive-nav-link>
            
            @if(auth()->user()->role === 'customer')
            <x-responsive-nav-link :href="route('customer.orders.index')" :active="request()->routeIs('customer.orders.*')" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-300">
                {{ __('My Orders') }}
            </x-responsive-nav-link>
            @endif
            
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'employee')
            <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-300">
                {{ __('Orders') }}
            </x-responsive-nav-link>
            @endif
            
            @if(auth()->user()->role === 'admin')
            <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-300">
                {{ __('Users') }}
            </x-responsive-nav-link>
            
            <x-responsive-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-300">
                {{ __('Customers') }}
            </x-responsive-nav-link>
            @endif
            
            <x-responsive-nav-link :href="route('security.index')" :active="request()->routeIs('security.*')" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-300">
                {{ __('Security') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="flex items-center px-4">
                <div class="flex-shrink-0">
                    <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                        <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-3">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-300">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-300">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>