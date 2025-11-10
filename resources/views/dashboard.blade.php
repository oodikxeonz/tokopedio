<x-app-layout>
  <div class="p-8 bg-black min-h-screen text-gray-200">

    <!-- Header -->
    <div class="p-6 rounded-2xl border border-purple-700 bg-gray-900 shadow-sm mb-10 text-center">
      <h1 class="text-purple-400 text-3xl font-bold">
        Selamat Datang, {{ Auth::user()->name }} 
      </h1>
      <p class="text-gray-400 mt-2 text-sm">
        Temukan produk menarik dan pesan langsung dari toko kami
      </p>
    </div>

    <!-- Pencarian Produk -->
    <div class="max-w-3xl mx-auto mb-12">
      <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-purple-400 mb-1">Cari Produk Impianmu ✨</h2>
        <p class="text-gray-400 text-sm">Temukan produk terbaik dari toko kami hanya dengan sekali ketik</p>
      </div>

      <form action="{{ route('dashboard') }}" method="GET"
            class="flex items-center gap-3 bg-gray-900 rounded-2xl shadow-lg border border-purple-700 px-4 py-3 transition duration-300 hover:shadow-purple-700/30">

        <!-- Icon -->
        <div class="flex items-center text-purple-400">
          <i class="fa-solid fa-magnifying-glass text-lg"></i>
        </div>

        <!-- Input -->
        <input
          type="text"
          name="search"
          placeholder="Cari berdasarkan nama produk..."
          value="{{ request('search') }}"
          class="w-full bg-transparent text-base text-gray-200 placeholder-gray-500 focus:outline-none"
        >

        <!-- Tombol -->
        <button
          type="submit"
          class="flex items-center gap-2 px-6 py-2 bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold rounded-xl 
                 transform hover:scale-105 transition duration-300 shadow-md">
          <i class="fa-solid fa-search"></i>
          Cari
        </button>
      </form>

      <!-- Animasi kecil di bawah form -->
      <div class="flex justify-center mt-4">
        <span class="text-xs text-gray-500 italic">
          🔍 Gunakan kata kunci seperti <span class="text-purple-400 font-semibold">"tas"</span> atau <span class="text-purple-500 font-semibold">"sepatu"</span>
        </span>
      </div>
    </div>

    <!-- Grid Produk -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      @forelse ($produk as $item)
        <div class="group relative rounded-xl bg-gray-900 shadow-md border border-gray-700 
                    hover:shadow-purple-700/40 hover:-translate-y-1 transform transition duration-300 ease-in-out">
            
            <!-- Gambar Produk -->
            <div class="aspect-square overflow-hidden rounded-t-xl bg-gray-800 relative">
                @if($item->gambar)
                    <img src="{{ asset('storage/produk-images/'.$item->gambar) }}" 
                         alt="{{ $item->nama }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fa-solid fa-image text-4xl text-gray-600"></i>
                    </div>
                @endif

                <!-- Badge stok di pojok atas -->
                <span class="absolute top-2 left-2 text-xs font-semibold px-2 py-1 rounded-full 
                             bg-purple-800 text-purple-200 shadow">
                    <i class="fa-solid fa-box"></i> {{ $item->stok }}
                </span>
            </div>

            <!-- Info Produk -->
            <div class="p-4">
                <h2 class="font-semibold text-base text-purple-300 mb-2 line-clamp-1 flex items-center gap-1">
                    <i class="fa-solid fa-tag text-purple-400"></i> {{ $item->nama }}
                </h2>

                <p class="text-purple-400 font-bold text-sm mb-2 flex items-center gap-1">
                    <i class="fa-solid fa-money-bill-wave"></i> Rp {{ number_format($item->harga, 0, ',', '.') }}
                </p>

                <p class="text-xs text-gray-400 mb-4 flex items-center gap-1">
                    <i class="fa-solid fa-boxes-stacked text-gray-500"></i> Stok: {{ $item->stok }}
                </p>

                <!-- Tombol -->
                <a href="{{ route('order.show', $item->id) }}" 
                   class="flex items-center justify-center gap-2 w-full bg-purple-700 hover:bg-purple-800 
                          text-white py-2 rounded-lg font-semibold shadow-md transition">
                    <i class="fa-solid fa-cart-shopping"></i> Beli Sekarang
                </a>
            </div>
        </div>
      @empty
        <div class="col-span-full text-center py-16 text-gray-500 italic">
          Belum ada produk tersedia 
        </div>
      @endforelse
    </div>

  </div>
</x-app-layout>
