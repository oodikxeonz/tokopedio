<x-app-layout>
    <div class="p-10 bg-gradient-to-r from-indigo-100 via-purple-100 to-pink-100 min-h-screen">
        <div class="bg-white shadow-lg rounded-2xl p-8 border border-purple-100">
            <h1 class="text-2xl font-bold text-purple-700 mb-6">Riwayat Pesanan</h1>

            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-purple-100 text-purple-700 text-left">
                        <th class="p-3">Produk</th>
                        <th class="p-3">Jumlah</th>
                        <th class="p-3">Total Harga</th>
                        <th class="p-3">Kurir</th>
                        <th class="p-3">Pembayaran</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="border-b hover:bg-purple-50 transition">
                            <td class="p-3">{{ $order->produk->nama ?? '-' }}</td>
                            <td class="p-3">{{ $order->jumlah }}</td>
                            <td class="p-3 font-semibold text-gray-800">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="p-3">{{ $order->kurir }}</td>
                            <td class="p-3">{{ $order->metode_pembayaran }}</td>
                            <td class="p-3">
                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                    @if($order->status === 'menunggu konfirmasi') bg-yellow-100 text-yellow-700
                                    @elseif($order->status === 'dikirim') bg-blue-100 text-blue-700
                                    @elseif($order->status === 'diterima') bg-green-100 text-green-700
                                    @else bg-gray-100 text-gray-700 @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="p-3 text-center">
                               <a href="{{ route('order.detail', $order->id) }}" 
                                 class="text-indigo-600 hover:underline font-medium">Detail</a>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-gray-500 py-6">
                                Belum ada riwayat pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
