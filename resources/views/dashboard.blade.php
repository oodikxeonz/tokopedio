<x-app-layout>
  <div class="p-8 bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 min-h-screen">

    <!-- Header -->
    <div class="p-6 rounded-2xl border border-purple-200 bg-white shadow-sm mb-10 text-center">
      <h1 class="text-gray-800 text-3xl font-bold">
        Selamat Datang, {{ Auth::user()->name }} 
      </h1>
      <p class="text-gray-500 mt-2 text-sm">
        Temukan produk menarik dan pesan langsung dari toko kami
      </p>
    </div>

    <!-- Pencarian Produk -->
    <div class="max-w-3xl mx-auto mb-12">
      <form action="{{ route('dashboard') }}" method="GET" class="flex items-center gap-2 bg-white rounded-full shadow-md border border-purple-200 p-2">
        <div class="flex items-center flex-grow px-3">
          <i class="fa-solid fa-magnifying-glass text-gray-400 mr-3"></i>
          <input 
            type="text" 
            name="search" 
            placeholder="Cari produk berdasarkan nama..." 
            value="{{ request('search') }}"
            class="w-full bg-transparent text-sm focus:outline-none text-gray-700"
          >
        </div>
        <button 
          type="submit" 
          class="px-6 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm font-semibold rounded-full hover:from-purple-600 hover:to-pink-600 transition-all duration-300 shadow-md hover:shadow-lg">
          Cari
        </button>
      </form>
    </div>

    <!-- Grid Produk -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      @forelse ($produk as $item)
        <div class="relative group bg-white border border-purple-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

          <!-- Gambar Produk -->
          <div class="relative w-full h-52 overflow-hidden">
            @if ($item->gambar)
              <img src="{{ asset('storage/produk-images/'.$item->gambar) }}" 
                   alt="{{ $item->nama }}" 
                   class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
              <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-purple-50 to-pink-50 text-gray-400 text-2xl">
                <i class="fa-solid fa-box"></i>
              </div>
            @endif

            <!-- Badge Status -->
            <div class="absolute top-3 left-3">
              <span class="text-xs px-3 py-1 rounded-full font-semibold 
                {{ $item->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                {{ ucfirst($item->status) }}
              </span>
            </div>

            <!-- Tombol Aksi (Hover) -->
            <div class="absolute inset-0 bg-black bg-opacity-30 opacity-0 group-hover:opacity-100 flex justify-center items-center transition duration-300">
              <a href="{{ route('order.show', $item->id) }}"
                 class="px-5 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-semibold rounded-lg shadow-md hover:from-purple-600 hover:to-pink-600 transition transform hover:scale-105">
                Beli Produk
              </a>
            </div>
          </div>

          <!-- Info Produk -->
          <div class="p-5">
            <h3 class="font-semibold text-gray-800 text-lg mb-1 group-hover:text-purple-600 transition">
              {{ $item->nama }}
            </h3>

            <p class="text-purple-600 font-bold text-base">
              Rp {{ number_format($item->harga, 0, ',', '.') }}
            </p>

            <div class="flex justify-between items-center mt-3">
              <span class="text-gray-500 text-sm">{{ $item->stok }} stok</span>
              <span class="text-sm text-gray-400 italic">ID: {{ $item->id }}</span>
            </div>
          </div>
        </div>
      @empty
        <div class="col-span-full text-center py-16 text-gray-400 italic">
          Belum ada produk tersedia 
        </div>
      @endforelse
    </div>

  </div>
</x-app-layout>
