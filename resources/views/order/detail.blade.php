<x-app-layout>
  <div class="min-h-screen bg-black text-gray-200 py-10 px-6">
    <div class="max-w-3xl mx-auto bg-gray-900 rounded-2xl shadow-md border border-purple-700 p-8">

      <!-- Header -->
      <div class="flex justify-between items-center mb-6 border-b border-purple-800 pb-3">
        <h1 class="text-2xl font-bold text-purple-400">Detail Pesanan</h1>
        <a href="{{ route('orders.history') }}" 
           class="px-5 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg font-semibold transition">
          ← Kembali
        </a>
      </div>

      <!-- Produk -->
      <div class="flex flex-col md:flex-row gap-6 mb-8">
        @if($order->produk && $order->produk->gambar)
          <img src="{{ asset('storage/produk-images/'.$order->produk->gambar) }}" 
               alt="{{ $order->produk->nama }}" 
               class="w-48 h-48 object-cover rounded-xl shadow-md border border-purple-700">
        @else
          <div class="w-48 h-48 flex items-center justify-center bg-gray-800 text-gray-500 rounded-xl border border-purple-700">
            Tidak ada gambar
          </div>
        @endif

        <div class="flex-1">
          <h2 class="text-xl font-semibold text-purple-300 mb-2">{{ $order->produk->nama ?? 'Produk telah dihapus' }}</h2>
          <p class="text-gray-400 mb-1">Harga Satuan: <span class="text-purple-400 font-semibold">Rp {{ number_format($order->produk->harga ?? 0, 0, ',', '.') }}</span></p>
          <p class="text-gray-400 mb-1">Jumlah: <span class="text-purple-400 font-semibold">{{ $order->jumlah }}</span></p>
          <p class="text-gray-400 mb-1">Kurir: <span class="text-purple-400 font-semibold">{{ $order->kurir }}</span></p>
          <p class="text-gray-400 mb-1">Metode Pembayaran: <span class="text-purple-400 font-semibold">{{ $order->metode_pembayaran }}</span></p>
          <p class="text-gray-400 mb-1">Tanggal Pesan: 
            <span class="text-purple-400 font-semibold">{{ $order->created_at->format('d M Y, H:i') }}</span>
          </p>

          <div class="mt-3">
            <span class="px-4 py-1 rounded-full text-sm font-semibold 
              @if($order->status == 'selesai') bg-green-900/50 text-green-400
              @elseif($order->status == 'dikirim') bg-blue-900/50 text-blue-400
              @else bg-yellow-900/50 text-yellow-400 @endif">
              Status: {{ ucfirst($order->status) }}
            </span>
          </div>
        </div>
      </div>

      <!-- Info Pengiriman -->
      <div class="bg-gray-900 border border-purple-700 rounded-xl p-6 mb-8 shadow-inner">
        <h3 class="text-lg font-semibold text-purple-400 mb-4">Informasi Pengiriman</h3>
        <div class="space-y-2 text-gray-300">
          <p><span class="font-semibold text-purple-300">Nama Penerima:</span> {{ $order->nama_penerima }}</p>
          <p><span class="font-semibold text-purple-300">No. Telepon:</span> {{ $order->no_telepon }}</p>
          <p><span class="font-semibold text-purple-300">Tipe Alamat:</span> {{ $order->tipe_alamat }}</p>
          <p><span class="font-semibold text-purple-300">Alamat:</span> {{ $order->alamat }}</p>
        </div>
      </div>

      <!-- Ringkasan Pembayaran -->
      <div class="bg-gray-900 border border-purple-700 rounded-xl p-6">
        <h3 class="text-lg font-semibold text-purple-400 mb-4">Ringkasan Pembayaran</h3>
        <div class="space-y-2 text-gray-300">
          <p>Harga Produk: <span class="text-purple-400">Rp {{ number_format($order->produk->harga ?? 0, 0, ',', '.') }}</span></p>
          <p>Jumlah: <span class="text-purple-400">{{ $order->jumlah }}</span></p>
          <p>Biaya Pengiriman: <span class="text-purple-400">Rp 3.500</span></p>
          <p>Biaya Layanan: <span class="text-purple-400">Rp 2.000</span></p>
          <hr class="my-3 border-purple-700/50">
          <p class="text-lg font-bold text-purple-300">
            Total: Rp {{ number_format(($order->total_harga ?? 0) + 5500, 0, ',', '.') }}
          </p>
        </div>
      </div>

    </div>
  </div>
</x-app-layout>
