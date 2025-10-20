<x-app-layout>
    <div class="p-8 bg-gradient-to-r from-indigo-900 via-purple-100 to-pink-100 min-h-screen">
        
        <!-- Header Halo -->
        <div class="p-6 rounded-xl border-2 border-dashed border-indigo-200 bg-white shadow-md mb-6">
            <h1 class="text-gray-700 text-2xl font-semibold">
                Halo, {{ Auth::user()->name }}
            </h1>
            <p class="text-gray-500 mt-1">Selamat datang di halaman kelola produk Anda 👋</p>
        </div>

        <!-- Header Kelola Produk -->
        <div class="p-6 rounded-xl bg-white shadow-md mb-6 flex flex-row justify-between items-center">
            <div>
                <h1 class="text-gray-800 font-extrabold text-xl mb-1">Kelola Produk</h1>
                <p class="text-indigo-500 text-sm">Kelola, edit, atau hapus produk yang Anda miliki</p>
            </div>
            <a href="{{ route('seller.create') }}" 
               class="p-3 rounded-lg bg-gradient-to-r from-indigo-400 to-purple-400 text-white font-semibold shadow-md hover:from-indigo-500 hover:to-purple-500 transition duration-300">
                + Tambah Produk
            </a>
        </div>

        <!-- Tabel Produk -->
        <div class="overflow-x-auto rounded-lg shadow-md bg-white">
            <table class="w-full text-sm text-left text-gray-700">
                <thead class="text-xs uppercase bg-gradient-to-r from-indigo-200 to-purple-200 text-gray-800">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Gambar</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $item)
                        <tr class="border-b border-gray-200 hover:bg-indigo-50 transition duration-200 ease-in-out">
                            <td class="px-6 py-4 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-800">{{ $item->nama }}</td>
                            <td class="px-6 py-4">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">{{ $item->stok }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $item->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/produk-images/'.$item->gambar) }}" 
                                         alt="{{ $item->nama }}" 
                                         class="w-16 h-16 object-cover rounded-lg shadow-sm border border-gray-200">
                                @else
                                    <span class="text-gray-400 italic">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <a href="{{ route('seller.show', $item->id) }}" 
                                   class="inline-block bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded-md text-xs font-semibold transition">
                                    Lihat
                                </a>
                                <a href="{{ route('seller.edit', $item->id) }}" 
                                   class="inline-block bg-yellow-100 text-yellow-700 hover:bg-yellow-200 px-3 py-1 rounded-md text-xs font-semibold transition">
                                    Edit
                                </a>
                                <form action="{{ route('seller.destroy', $item->id) }}" 
                                      method="POST" class="inline-block"
                                      onsubmit="return confirm('Yakin mau hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="bg-pink-100 text-pink-700 hover:bg-pink-200 px-3 py-1 rounded-md text-xs font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-6 text-center text-gray-400 italic">
                                Belum ada produk yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>
