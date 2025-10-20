<x-app-layout>
  <div class="min-h-screen flex justify-center bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 py-10 px-4">
    <div class="w-full max-w-4xl bg-white shadow-md border border-purple-100 rounded-2xl p-8">

      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-purple-700">Form Pemesanan Produk</h1>
        <a href="{{ route('dashboard') }}" 
           class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg font-semibold transition">
          Kembali
        </a>
      </div>

      <!-- Informasi Produk -->
      <div class="mb-8 bg-gradient-to-r from-purple-50 to-pink-50 border border-purple-100 rounded-xl p-6">
        <div class="flex justify-center mb-5">
          @if ($produk->gambar)
            <img src="{{ asset('storage/produk-images/'.$produk->gambar) }}" 
                 alt="{{ $produk->nama }}" 
                 class="w-72 h-72 object-cover rounded-xl shadow-md border border-purple-100 hover:scale-105 transition-transform duration-300">
          @else
            <div class="w-72 h-72 flex items-center justify-center bg-purple-50 border border-purple-100 rounded-xl text-gray-400">
              Tidak ada gambar
            </div>
          @endif
        </div>

        <h2 class="text-xl font-semibold text-gray-800 mb-2 text-center">{{ $produk->nama }}</h2>
        <p class="text-purple-600 font-medium mb-1 text-center">
          Harga: Rp {{ number_format($produk->harga, 0, ',', '.') }}
        </p>
        <p class="text-gray-600 mb-2 text-center">Stok tersedia: 
          <span class="font-semibold">{{ $produk->stok }}</span>
        </p>
        <p class="text-gray-700 leading-relaxed text-center">
          {{ $produk->deskripsi ?? 'Tidak ada deskripsi produk.' }}
        </p>
      </div>

      <p class="text-gray-500 mb-8 text-center">
        Isi alamat pengiriman, pilih kurir, dan metode pembayaran sebelum checkout.
      </p>

      <!-- Form Pemesanan -->
      <form action="{{ route('order.store', $produk->id) }}" method="POST" class="space-y-6">
        @csrf

        <input type="hidden" name="nama_pemesan" value="{{ Auth::user()->name }}">
        <input type="hidden" name="produk_id" value="{{ $produk->id }}">

        <!-- Nama Penerima -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Penerima</label>
          <input type="text" name="nama_penerima" required
                 class="w-full px-4 py-2 border border-purple-200 rounded-lg bg-purple-50 focus:ring-2 focus:ring-purple-300 focus:outline-none">
        </div>

        <!-- Nomor Telepon -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Telepon</label>
          <input type="tel" name="no_telepon" required
                 class="w-full px-4 py-2 border border-purple-200 rounded-lg bg-purple-50 focus:ring-2 focus:ring-purple-300 focus:outline-none"
                 placeholder="Contoh: 081234567890">
        </div>

        <!-- Alamat -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
          <textarea name="alamat" rows="3" required
                    class="w-full px-4 py-2 border border-purple-200 rounded-lg bg-purple-50 focus:ring-2 focus:ring-purple-300 focus:outline-none"></textarea>
        </div>

        <!-- Jenis Alamat -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Alamat</label>
          <div class="flex gap-6">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="radio" name="jenis_alamat" value="Rumah" class="text-purple-500" required>
              <span>Rumah</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="radio" name="jenis_alamat" value="Kantor" class="text-purple-500">
              <span>Kantor</span>
            </label>
          </div>
        </div>

        <!-- Jumlah -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah</label>
          <input type="number" id="jumlah" name="jumlah" value="1" min="1"
                 class="w-full px-4 py-2 border border-purple-200 rounded-lg bg-purple-50 focus:ring-2 focus:ring-purple-300 focus:outline-none">
        </div>

        <!-- Kurir -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-3">Pilih Kurir Pengiriman</label>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <label class="cursor-pointer border rounded-xl p-4 bg-purple-50 hover:bg-purple-100 hover:border-purple-300 transition flex flex-col items-center text-center">
              <input type="radio" name="kurir" value="JNT" class="hidden peer" required>
              <div class="peer-checked:ring-2 peer-checked:ring-purple-400 peer-checked:bg-purple-100 rounded-xl p-3 w-full transition">
                <p class="font-semibold text-gray-800 text-lg">JNT Express</p>
                <p class="text-sm text-gray-500 mt-1">Cepat dan terpercaya</p>
              </div>
            </label>

            <label class="cursor-pointer border rounded-xl p-4 bg-purple-50 hover:bg-purple-100 hover:border-purple-300 transition flex flex-col items-center text-center">
              <input type="radio" name="kurir" value="JNE" class="hidden peer" required>
              <div class="peer-checked:ring-2 peer-checked:ring-purple-400 peer-checked:bg-purple-100 rounded-xl p-3 w-full transition">
                <p class="font-semibold text-gray-800 text-lg">JNE Express</p>
                <p class="text-sm text-gray-500 mt-1">Layanan luas dan cepat</p>
              </div>
            </label>

            <label class="cursor-pointer border rounded-xl p-4 bg-purple-50 hover:bg-purple-100 hover:border-purple-300 transition flex flex-col items-center text-center">
              <input type="radio" name="kurir" value="SiCepat" class="hidden peer" required>
              <div class="peer-checked:ring-2 peer-checked:ring-purple-400 peer-checked:bg-purple-100 rounded-xl p-3 w-full transition">
                <p class="font-semibold text-gray-800 text-lg">SiCepat</p>
                <p class="text-sm text-gray-500 mt-1">Pengiriman hemat dan cepat</p>
              </div>
            </label>
          </div>
        </div>

        <!-- Metode Pembayaran -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Metode Pembayaran</label>
          <div class="space-y-3">
            <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer hover:border-purple-300 transition">
              <input type="radio" name="metode_pembayaran" value="COD" checked>
              <div>
                <span class="font-semibold text-gray-800">Bayar di Tempat (COD)</span>
                <p class="text-gray-500 text-sm">Bayar langsung saat kurir tiba.</p>
              </div>
            </label>

            <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer hover:border-purple-300 transition">
              <input type="radio" name="metode_pembayaran" value="Transfer">
              <div>
                <span class="font-semibold text-gray-800">Transfer Bank</span>
                <p class="text-gray-500 text-sm">Transfer ke rekening 123456789 a.n. Pembeli.</p>
              </div>
            </label>

            <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer hover:border-purple-300 transition">
              <input type="radio" name="metode_pembayaran" value="E-Wallet">
              <div>
                <span class="font-semibold text-gray-800">E-Wallet</span>
                <p class="text-gray-500 text-sm">Bayar melalui Dana, OVO, atau GoPay.</p>
              </div>
            </label>
          </div>
        </div>

        <!-- Ringkasan Pembayaran -->
        <div class="border-t pt-6 mt-6 text-right space-y-1">
          <p class="text-gray-700">Subtotal Pesanan: 
            <span id="subtotal" class="font-semibold text-gray-800">
              Rp {{ number_format($produk->harga, 0, ',', '.') }}
            </span>
          </p>
          <p class="text-gray-700">Biaya Pengiriman: <span class="font-semibold">Rp 3.500</span></p>
          <p class="text-gray-700">Biaya Layanan: <span class="font-semibold">Rp 2.000</span></p>
          <p class="text-lg font-bold text-purple-700 mt-2">Total Pembayaran: 
            <span id="total">Rp {{ number_format($produk->harga + 5500, 0, ',', '.') }}</span>
          </p>
        </div>

        <!-- Tombol -->
        <div class="pt-4">
          <button type="submit"
            class="w-full py-3 rounded-lg text-white font-semibold bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 hover:from-indigo-500 hover:to-pink-500 transition shadow-md">
            Checkout Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- JS Hitung Total -->
  <script>
    const harga = {{ $produk->harga ?? 0 }};
    const biayaPengiriman = 3500;
    const biayaLayanan = 2000;
    const jumlahInput = document.getElementById('jumlah');
    const subtotalEl = document.getElementById('subtotal');
    const totalEl = document.getElementById('total');

    jumlahInput.addEventListener('input', () => {
      const jumlah = parseInt(jumlahInput.value) || 0;
      const subtotal = harga * jumlah;
      const total = subtotal + biayaPengiriman + biayaLayanan;

      subtotalEl.textContent = subtotal.toLocaleString('id-ID');
      totalEl.textContent = total.toLocaleString('id-ID');
    });
  </script>
</x-app-layout>
