<x-app-layout>
    <div class="p-10 bg-gradient-to-r from-indigo-100 via-purple-100 to-pink-100 min-h-screen flex justify-center items-center">
        <div class="bg-white shadow-lg rounded-2xl w-full max-w-3xl p-10 border border-purple-100">

            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-purple-700">   Detail Produk</h1>
                <a href="{{ route('seller.produk.index') }}" 
                   class="px-5 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold shadow-sm transition">
                    ← Kembali
                </a>
            </div>

            <!-- Isi Konten -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">

                <!-- Gambar Produk -->
                <div class="flex justify-center">
                    @if ($produk->gambar)
                        <img src="{{ asset('storage/produk-images/'.$produk->gambar) }}" 
                             alt="{{ $produk->nama }}" 
                             class="rounded-xl w-72 h-72 object-cover shadow-md border border-purple-100">
                    @else
                        <div class="w-72 h-72 flex items-center justify-center rounded-xl bg-purple-50 text-gray-400 italic border border-purple-100">
                            Tidak ada gambar
                        </div>
                    @endif
                </div>

                <!-- Detail Produk -->
                <div class="space-y-5">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-700">Nama Produk</h2>
                        <p class="bg-purple-50 text-gray-900 px-4 py-2 rounded-lg border border-purple-100">{{ $produk->nama }}</p>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-1">
                            <h2 class="text-lg font-semibold text-gray-700">Harga</h2>
                            <p class="bg-purple-50 text-gray-900 px-4 py-2 rounded-lg border border-purple-100">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="flex-1">
                            <h2 class="text-lg font-semibold text-gray-700">Stok</h2>
                            <p class="bg-purple-50 text-gray-900 px-4 py-2 rounded-lg border border-purple-100">{{ $produk->stok }}</p>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-gray-700">Status</h2>
                        <span class="px-4 py-2 rounded-full text-sm font-semibold 
                            {{ $produk->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($produk->status) }}
                        </span>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-gray-700">Deskripsi</h2>
                        <p class="bg-purple-50 text-gray-800 px-4 py-3 rounded-lg border border-purple-100 whitespace-pre-line">
                            {{ $produk->deskripsi ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="mt-10 flex justify-end gap-4">
                <form action="{{ route('seller.produk.destroy', $produk->id) }}" method="POST" 
                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-2 rounded-lg text-white bg-gradient-to-r from-pink-400 to-red-400 hover:from-pink-500 hover:to-red-500 font-semibold shadow-md transition">
                        Hapus
                    </button>
                </form>

                <a href="{{ route('seller.produk.edit', $produk->id) }}" 
                   class="px-6 py-2 rounded-lg text-white bg-gradient-to-r from-indigo-400 to-purple-400 hover:from-indigo-500 hover:to-purple-500 font-semibold shadow-md transition">
                    Edit Produk
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
