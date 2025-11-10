<x-app-layout>
  <div class="container mx-auto px-6 py-10 min-h-screen bg-black text-gray-200">
    <h1 class="text-2xl font-bold mb-6 text-purple-400">Pesanan Masuk</h1>

    <div class="bg-gray-900 border border-purple-700/50 rounded-2xl shadow-lg overflow-hidden">
      <table class="min-w-full border-collapse">
        <thead>
          <tr class="bg-gray-800 text-purple-400 border-b border-purple-700/30">
            <th class="py-3 px-4 text-left text-sm font-semibold">No</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Nama Pembeli</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Produk</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Jumlah</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Total Harga</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Metode Pembayaran</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Status</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-800">
          @forelse($orders as $index => $order)
            <tr class="hover:bg-gray-800/70 transition duration-300">
              <td class="py-3 px-4 text-sm text-gray-300">{{ $index + 1 }}</td>
              <td class="py-3 px-4 text-sm text-gray-300">{{ $order->nama_pemesan ?? '-' }}</td>
              <td class="py-3 px-4 text-sm text-gray-300">{{ $order->produk->nama ?? '-' }}</td>
              <td class="py-3 px-4 text-sm text-gray-300">{{ $order->jumlah }}</td>
              <td class="py-3 px-4 text-sm font-semibold text-purple-300">
                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
              </td>
              <td class="py-3 px-4 text-sm text-gray-300">
                {{ ucfirst($order->metode_pembayaran) ?? '-' }}
              </td>
              <td class="py-3 px-4 text-sm">
                @if($order->status == 'menunggu')
                  <span class="bg-yellow-900/40 text-yellow-400 px-3 py-1 rounded-full text-xs font-semibold">
                    Menunggu
                  </span>
                @elseif($order->status == 'diterima')
                  <span class="bg-green-900/40 text-green-400 px-3 py-1 rounded-full text-xs font-semibold">
                    Diterima
                  </span>
                @elseif($order->status == 'ditolak')
                  <span class="bg-red-900/40 text-red-400 px-3 py-1 rounded-full text-xs font-semibold">
                    Ditolak
                  </span>
                @endif
              </td>
              <td class="py-3 px-4 text-sm space-x-2">
                @if($order->status == 'menunggu konfirmasi')
                  <form action="{{ route('seller.updateStatus', ['id' => $order->id, 'status' => 'diterima']) }}" method="POST" class="inline">
                    @csrf
                    @method('patch')
                    <button type="submit" class="bg-green-600 hover:bg-green-500 text-white px-3 py-1 rounded-md text-xs font-semibold transition">
                      Terima
                    </button>
                  </form>
                  <form action="{{ route('seller.updateStatus', ['id' => $order->id, 'status' => 'ditolak']) }}" method="POST" class="inline">
                    @csrf
                    @method('patch')
                    <button type="submit" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded-md text-xs font-semibold transition">
                      Tolak
                    </button>
                  </form>
                @else
                  <span class="text-gray-500 text-xs italic">Tidak ada aksi</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="py-6 text-center text-gray-500 italic">
                Belum ada pesanan masuk
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</x-app-layout>
