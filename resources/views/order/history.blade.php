<x-app-layout>
  <div class="p-10 bg-black min-h-screen text-gray-200">
    <div class="bg-gray-900 shadow-md rounded-2xl p-8 border border-purple-700">
      <h1 class="text-2xl font-bold text-purple-400 mb-6">Riwayat Pesanan</h1>

      <table class="w-full border-collapse overflow-hidden rounded-xl">
        <thead>
          <tr class="bg-gray-800 text-purple-400 text-left border-b border-purple-700/50">
            <th class="p-3 font-semibold">Produk</th>
            <th class="p-3 font-semibold">Jumlah</th>
            <th class="p-3 font-semibold">Total Harga</th>
            <th class="p-3 font-semibold">Kurir</th>
            <th class="p-3 font-semibold">Pembayaran</th>
            <th class="p-3 font-semibold">Status</th>
            <th class="p-3 text-center font-semibold">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($orders as $order)
            <tr class="border-b border-gray-800 hover:bg-gray-800/80 transition">
              <td class="p-3 text-gray-300">{{ $order->produk->nama ?? '-' }}</td>
              <td class="p-3 text-gray-300">{{ $order->jumlah }}</td>
              <td class="p-3 font-semibold text-purple-300">
                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
              </td>
              <td class="p-3 text-gray-300">{{ $order->kurir }}</td>
              <td class="p-3 text-gray-300">{{ $order->metode_pembayaran }}</td>
              <td class="p-3">
                <span class="px-3 py-1 rounded-full text-sm font-semibold
                  @if($order->status === 'menunggu konfirmasi') bg-yellow-900/40 text-yellow-400
                  @elseif($order->status === 'dikirim') bg-blue-900/40 text-blue-400
                  @elseif($order->status === 'diterima') bg-green-900/40 text-green-400
                  @else bg-gray-800/50 text-gray-400 @endif">
                  {{ ucfirst($order->status) }}
                </span>
              </td>
              <td class="p-3 text-center">
                <a href="{{ route('order.detail', $order->id) }}" 
                   class="text-purple-400 hover:text-purple-300 font-medium transition duration-300">
                   Detail
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-gray-500 py-6 italic">
                Belum ada riwayat pesanan.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</x-app-layout>
