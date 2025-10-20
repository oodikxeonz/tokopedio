<x-app-layout>
<div class="container mx-auto px-6 py-10">
    <h1 class="text-2xl font-semibold mb-6 text-gray-800">Pesanan Masuk</h1>

    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <table class="min-w-full border-collapse">
            <thead>
                <tr class="bg-purple-100 text-gray-700">
                    <th class="py-3 px-4 text-left text-sm font-medium">No</th>
                    <th class="py-3 px-4 text-left text-sm font-medium">Nama Pembeli</th>
                    <th class="py-3 px-4 text-left text-sm font-medium">Produk</th>
                    <th class="py-3 px-4 text-left text-sm font-medium">Jumlah</th>
                    <th class="py-3 px-4 text-left text-sm font-medium">Total Harga</th>
                    <th class="py-3 px-4 text-left text-sm font-medium">Metode Pembayaran</th>
                    <th class="py-3 px-4 text-left text-sm font-medium">Status</th>
                    <th class="py-3 px-4 text-left text-sm font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($orders as $index => $order)
                <tr class="hover:bg-purple-50 transition">
                    <td class="py-3 px-4 text-sm text-gray-700">{{ $index + 1 }}</td>
                    <td class="py-3 px-4 text-sm text-gray-700">{{ $order->nama_pemesan ?? '-' }}</td>
                    <td class="py-3 px-4 text-sm text-gray-700">{{ $order->produk->nama ?? '-' }}</td>
                    <td class="py-3 px-4 text-sm text-gray-700">{{ $order->jumlah }}</td>
                    <td class="py-3 px-4 text-sm text-gray-700">
                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="py-3 px-4 text-sm text-gray-700">
                        {{ ucfirst($order->metode_pembayaran) ?? '-' }}
                    </td>
                    <td class="py-3 px-4 text-sm">
                        @if($order->status == 'menunggu')
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">Menunggu</span>
                        @elseif($order->status == 'diterima')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Diterima</span>
                        @elseif($order->status == 'ditolak')
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">Ditolak</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-sm space-x-2">
                        @if($order->status == 'menunggu konfirmasi')
                        <form action="{{ route('seller.updateStatus', ['id' => $order->id, 'status' => 'diterima']) }}" method="POST" class="inline">
                            @csrf
                            @method('patch')
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md text-xs">
                                Terima
                            </button>
                        </form>
                        <form action="{{ route('seller.updateStatus', ['id' => $order->id, 'status' => 'ditolak']) }}" method="POST" class="inline">
                            @csrf
                            @method('patch')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-xs">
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
                    <td colspan="8" class="py-4 text-center text-gray-500 text-sm">
                        Belum ada pesanan masuk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>
