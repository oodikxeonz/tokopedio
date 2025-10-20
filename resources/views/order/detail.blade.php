<x-app-layout>
  <div class="min-h-screen bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 py-10 px-6">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-md border border-purple-100 p-8">

      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-purple-700">Detail Pesanan</h1>
        <a href="{{ route('orders.history') }}" 
           class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg font-semibold transition">
          ← Kembali
        </a>
      </div>

      <!-- Produk -->
      <div class="flex flex-col md:flex-row gap-6 mb-8">
        @if($order->produk && $order->produk->gambar)
          <img src="{{ asset('storage/produk-images/'.$order->produk->gambar) }}" 
               alt="{{ $order->produk->nama }}" 
               class="w-48 h-48 object-cover rounded-xl shadow-md border border-purple-100">
        @else
          <div class="w-48 h-48 flex items-center justify-center bg-purple-50 text-gray-400 rounded-xl border border-purple-100">
            Tidak ada gambar
          </div>
        @endif

        <div class="flex-1">
          <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $order->produk->nama ?? 'Produk telah dihapus' }}</h2>
          <p class="text-gray-600 mb-1">Harga Satuan: Rp {{ number_format($order->produk->harga ?? 0, 0, ',', '.') }}</p>
          <p class="text-gray-600 mb-1">Jumlah: <span class="font-semibold">{{ $order->jumlah }}</span></p>
          <p class="text-gray-600 mb-1">Kurir: <span class="font-semibold">{{ $order->kurir }}</span></p>
          <p class="text-gray-600 mb-1">Metode Pembayaran: <span class="font-semibold">{{ $order->metode_pembayaran }}</span></p>
          <p class="text-gray-600 mb-1">Tanggal Pesan: 
            <span class="font-semibold">{{ $order->created_at->format('d M Y, H:i') }}</span>
          </p>

          <div class="mt-3">
            <span class="px-4 py-1 rounded-full text-sm font-semibold 
              @if($order->status == 'selesai') bg-green-100 text-green-700
              @elseif($order->status == 'dikirim') bg-blue-100 text-blue-700
              @else bg-yellow-100 text-yellow-700 @endif">
              Status: {{ ucfirst($order->status) }}
            </span>
          </div>
        </div>
      </div>

      <!-- Info Pengiriman -->
      <div class="bg-purple-50 border border-purple-100 rounded-xl p-6 mb-8">
        <h3 class="text-lg font-semibold text-purple-700 mb-4">Informasi Pengiriman</h3>
        <div class="space-y-2 text-gray-700">
          <p><span class="font-semibold">Nama Penerima:</span> {{ $order->nama_penerima }}</p>
          <p><span class="font-semibold">No. Telepon:</span> {{ $order->no_telepon }}</p>
          <p><span class="font-semibold">Tipe Alamat:</span> {{ $order->tipe_alamat }}</p>
          <p><span class="font-semibold">Alamat:</span> {{ $order->alamat }}</p>
        </div>
      </div>

      <!-- Ringkasan Pembayaran -->
      <div class="bg-purple-50 border border-purple-100 rounded-xl p-6">
        <h3 class="text-lg font-semibold text-purple-700 mb-4">Ringkasan Pembayaran</h3>
        <div class="space-y-2 text-gray-700">
          <p>Harga Produk: Rp {{ number_format($order->produk->harga ?? 0, 0, ',', '.') }}</p>
          <p>Jumlah: {{ $order->jumlah }}</p>
          <p>Biaya Pengiriman: Rp 3.500</p>
          <p>Biaya Layanan: Rp 2.000</p>
          <hr class="my-2">
          <p class="text-lg font-bold text-purple-700">
            Total: Rp {{ number_format(($order->total_harga ?? 0) + 5500, 0, ',', '.') }}
          </p>
        </div>
      </div>

    </div>
  </div>
</x-app-layout>
