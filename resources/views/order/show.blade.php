<x-app-layout>
  <div class="min-h-screen bg-black text-gray-200 p-6 md:p-10">

    <!-- Breadcrumb -->
    <nav class="flex mb-6 text-sm text-gray-400 font-medium">
      <a href="{{ route('dashboard') }}" class="flex items-center hover:text-purple-400 transition">
        <i class="fa-solid fa-house mr-1"></i> Dashboard
      </a>
      <i class="fa-solid fa-chevron-right mx-2 text-gray-600"></i>
      <span class="flex items-center text-gray-500">
        <i class="fa-solid fa-tag mr-1"></i> {{ $produk->nama }}
      </span>
    </nav>

    <div class="grid md:grid-cols-2 gap-8 max-w-6xl mx-auto">

      <!-- LEFT: Produk -->
      <div class="bg-gray-900 border border-purple-700 shadow-md rounded-2xl overflow-hidden">
        <div class="aspect-square bg-gray-800 flex justify-center items-center">
          @if ($produk->gambar)
            <img src="{{ asset('storage/produk-images/'.$produk->gambar) }}" 
                 alt="{{ $produk->nama }}" 
                 class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
          @else
            <div class="text-gray-500 text-center">Tidak ada gambar</div>
          @endif
        </div>

        <div class="p-6">
          <h1 class="text-2xl font-bold text-purple-400 mb-2 flex items-center gap-2">
            <i class="fa-solid fa-tag text-purple-500"></i> {{ $produk->nama }}
          </h1>
          <p class="text-xl font-semibold text-purple-300 mb-2">
            Rp {{ number_format($produk->harga, 0, ',', '.') }}
          </p>
          <p class="text-gray-400 mb-3">
            Stok tersedia: <span class="font-semibold text-purple-300">{{ $produk->stok }}</span>
          </p>
          <div class="text-gray-300 leading-relaxed">
            {!! nl2br(e($produk->deskripsi ?? 'Tidak ada deskripsi produk.')) !!}
          </div>
        </div>
      </div>

      <!-- RIGHT: Form -->
      <div class="bg-gray-900 border border-purple-700 shadow-md rounded-2xl p-6">
        <h2 class="text-xl font-bold text-purple-400 mb-4 flex items-center gap-2">
          <i class="fa-solid fa-shopping-cart text-purple-500"></i> Form Pemesanan
        </h2>

        <form action="{{ route('order.store', $produk->id) }}" method="POST" class="space-y-5">
          @csrf

          <input type="hidden" name="nama_pemesan" value="{{ Auth::user()->name }}">
          <input type="hidden" name="produk_id" value="{{ $produk->id }}">

          <!-- Nama Penerima -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-1">Nama Penerima</label>
            <input type="text" name="nama_penerima" required
                   class="w-full px-4 py-2 border border-gray-700 rounded-lg bg-gray-800 text-gray-200 focus:ring-2 focus:ring-purple-500 focus:outline-none">
          </div>

          <!-- Nomor Telepon -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-1">Nomor Telepon</label>
            <input type="tel" name="no_telepon" required
                   class="w-full px-4 py-2 border border-gray-700 rounded-lg bg-gray-800 text-gray-200 focus:ring-2 focus:ring-purple-500 focus:outline-none"
                   placeholder="Contoh: 081234567890">
          </div>

          <!-- Alamat -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-1">Alamat Lengkap</label>
            <textarea name="alamat" rows="3" required
                      class="w-full px-4 py-2 border border-gray-700 rounded-lg bg-gray-800 text-gray-200 focus:ring-2 focus:ring-purple-500 focus:outline-none"></textarea>
          </div>

          <!-- Jenis Alamat -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Jenis Alamat</label>
            <div class="flex gap-6">
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="radio" name="jenis_alamat" value="Rumah" class="text-purple-500 focus:ring-purple-600" required>
                <span>Rumah</span>
              </label>
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="radio" name="jenis_alamat" value="Kantor" class="text-purple-500 focus:ring-purple-600">
                <span>Kantor</span>
              </label>
            </div>
          </div>

          <!-- Jumlah dan Total -->
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-semibold text-gray-300 mb-1">Jumlah</label>
              <input type="number" id="jumlah" name="jumlah" value="1" min="1"
                     class="w-full px-4 py-2 border border-gray-700 rounded-lg bg-gray-800 text-gray-200 focus:ring-2 focus:ring-purple-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-300 mb-1">Total</label>
              <input type="text" id="total" readonly
                     value="Rp {{ number_format($produk->harga, 0, ',', '.') }}"
                     class="w-full px-4 py-2 border border-gray-700 rounded-lg bg-gray-800 text-purple-300 font-semibold">
            </div>
          </div>

          <!-- Kurir -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-1">Kurir Pengiriman</label>
            <select name="kurir" required
                    class="w-full px-4 py-2 border border-gray-700 rounded-lg bg-gray-800 text-gray-200 focus:ring-2 focus:ring-purple-500 focus:outline-none">
              <option value="">Pilih Kurir</option>
              <option value="JNT">JNT Express</option>
              <option value="JNE">JNE Express</option>
              <option value="SiCepat">SiCepat</option>
            </select>
          </div>

          <!-- Metode Pembayaran -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-1">Metode Pembayaran</label>
            <select name="metode_pembayaran" required
                    class="w-full px-4 py-2 border border-gray-700 rounded-lg bg-gray-800 text-gray-200 focus:ring-2 focus:ring-purple-500 focus:outline-none">
              <option value="">Pilih Metode Pembayaran</option>
              <option value="COD" selected>Bayar di Tempat (COD)</option>
              <option value="Transfer">Transfer Bank</option>
              <option value="E-Wallet">E-Wallet (OVO, Dana, GoPay)</option>
            </select>
          </div>

          <!-- Ringkasan -->
          <div class="border-t border-gray-800 pt-4 text-right space-y-1">
            <p class="text-gray-400">Subtotal:
              <span id="subtotal" class="font-semibold text-purple-300">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
            </p>
            <p class="text-gray-400">Biaya Pengiriman: <span class="font-semibold text-purple-300">Rp 3.500</span></p>
            <p class="text-gray-400">Biaya Layanan: <span class="font-semibold text-purple-300">Rp 2.000</span></p>
            <p class="text-lg font-bold text-purple-400">Total:
              <span id="totalAll">Rp {{ number_format($produk->harga + 5500, 0, ',', '.') }}</span>
            </p>
          </div>

          <!-- Tombol -->
          <button type="submit"
                  class="w-full py-3 rounded-lg text-white font-semibold bg-purple-700 hover:bg-purple-800 transition shadow-md flex items-center justify-center gap-2 transform hover:scale-105">
            <i class="fa-solid fa-arrow-right"></i> Checkout Sekarang
          </button>
        </form>
      </div>

    </div>
  </div>

  <script>
    const harga = {{ $produk->harga ?? 0 }};
    const biayaPengiriman = 3500;
    const biayaLayanan = 2000;
    const jumlahInput = document.getElementById('jumlah');
    const subtotalEl = document.getElementById('subtotal');
    const totalEl = document.getElementById('total');
    const totalAllEl = document.getElementById('totalAll');

    jumlahInput.addEventListener('input', () => {
      const jumlah = parseInt(jumlahInput.value) || 1;
      const subtotal = harga * jumlah;
      const total = subtotal + biayaPengiriman + biayaLayanan;

      subtotalEl.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
      totalEl.value = 'Rp ' + subtotal.toLocaleString('id-ID');
      totalAllEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
    });
  </script>
</x-app-layout>
