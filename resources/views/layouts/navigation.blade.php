<nav x-data="{ open: false }" class="bg-gray-900 border-b border-purple-800 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Kiri: Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-purple-400 hover:text-purple-300 transition">
                    TokoKapanLalu
                </a>
            </div>

            <!-- Tengah: Menu -->
            <div class="hidden space-x-8 sm:flex sm:items-center">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                   class="text-gray-300 hover:text-purple-400 font-medium {{ request()->routeIs('dashboard') ? 'text-purple-400 border-b-2 border-purple-500' : '' }}">
                    Beranda
                </a>

                <!-- Produk Saya (untuk seller) -->
                @if(Auth::check() && Auth::user()->role === 'seller')
                    <a href="{{ route('seller.index') }}"
                       class="text-gray-300 hover:text-purple-400 font-medium {{ request()->routeIs('seller.produk') ? 'text-purple-400 border-b-2 border-purple-500' : '' }}">
                        Produk Saya
                    </a>

                    <a href="{{ route('pesanan.index') }}"
                       class="text-gray-300 hover:text-purple-400 font-medium {{ request()->routeIs('seller.pesanan') ? 'text-purple-400 border-b-2 border-purple-500' : '' }}">
                        Pesanan Masuk
                    </a>
                @endif

                <!-- Riwayat Pesanan (untuk user biasa) -->
                @if(Auth::check() && Auth::user()->role !== 'seller')
                    <a href="{{ route('orders.history') }}"
                       class="text-gray-300 hover:text-purple-400 font-medium {{ request()->routeIs('orders.history') ? 'text-purple-400 border-b-2 border-purple-500' : '' }}">
                        Riwayat Pesanan
                    </a>
                @endif
            </div>

            <!-- Kanan: Dropdown Profile -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm font-medium text-gray-300 hover:text-purple-400 transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4 text-purple-400" viewBox="0 0 20 20">
                                    <path d="M5.516 7.548L10 12.032l4.484-4.484L16 9.064l-6 6-6-6z"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-gray-800 hover:text-purple-300">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        
                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="hover:bg-gray-800 hover:text-purple-300">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
