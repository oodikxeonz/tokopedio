<x-app-layout>
    <div class="p-8 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen flex justify-center">
        <div class="w-full max-w-lg p-8 rounded-2xl bg-white shadow-md border border-purple-100 text-gray-800">
            <h1 class="font-bold text-2xl mb-6 text-center text-purple-700">Edit Produk</h1>

            <!-- Form Start -->
            <form action="{{ route('seller.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col space-y-5">
                @csrf
                @method('PUT')

                <!-- Nama Produk -->
                <div>
                    <label for="nama" class="block mb-2 font-semibold text-gray-700">Nama Produk</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $produk->nama) }}" placeholder="Masukkan nama produk"
                        class="w-full px-3 py-2 border rounded-lg bg-purple-50 border-purple-200 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:bg-white transition" />
                </div>

                <!-- Harga & Stok -->
                <div class="flex gap-4">
                    <div class="flex-1">
                        <label for="harga" class="block mb-2 font-semibold text-gray-700">Harga Produk</label>
                        <input type="number" id="harga" name="harga" value="{{ old('harga', $produk->harga) }}" placeholder="Masukkan harga produk"
                            class="w-full px-3 py-2 border rounded-lg bg-purple-50 border-purple-200 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:bg-white transition" />
                    </div>
                    <div class="flex-1">
                        <label for="stok" class="block mb-2 font-semibold text-gray-700">Stok Produk</label>
                        <input type="number" id="stok" name="stok" value="{{ old('stok', $produk->stok) }}" placeholder="Masukkan stok produk"
                            class="w-full px-3 py-2 border rounded-lg bg-purple-50 border-purple-200 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:bg-white transition" />
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block mb-2 font-semibold text-gray-700">Status Produk</label>
                    <select id="status" name="status"
                        class="w-full px-3 py-2 border rounded-lg bg-purple-50 border-purple-200 text-gray-800 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:bg-white transition">
                        <option value="aktif" {{ old('status', $produk->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $produk->status) === 'nonaktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <!-- Gambar -->
                <div>
                    <label for="gambar" class="block mb-2 font-semibold text-gray-700">Gambar Produk</label>
                    <div class="flex items-center gap-4">
                        @if ($produk->gambar)
                            <img src="{{ asset('storage/produk-images/'.$produk->gambar) }}" alt="{{ $produk->nama }}" class="w-20 h-20 object-cover rounded-lg shadow-sm border border-purple-100">
                        @endif
                        <input type="file" id="gambar" name="gambar"
                            class="w-full text-gray-700 file:rounded-lg file:border-0 file:bg-purple-200 file:text-purple-700 hover:file:bg-purple-300 transition" />
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="deskripsi" class="block mb-2 font-semibold text-gray-700">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Masukkan deskripsi produk"
                        class="w-full px-3 py-2 border rounded-lg bg-purple-50 border-purple-200 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:bg-white resize-none transition">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>

                <!-- Tombol -->
                <div class="flex justify-between items-center">
                    <a href="{{ route('seller.index') }}"
                        class="px-5 py-2 rounded-lg text-gray-600 bg-gray-100 hover:bg-gray-200 font-semibold transition">
                        Kembali
                    </a>
                    <button type="submit"
                        class="bg-gradient-to-r from-indigo-400 to-purple-400 hover:from-indigo-500 hover:to-purple-500 px-6 py-2 rounded-lg text-white font-semibold shadow-md transition duration-300">
                        Update
                    </button>
                </div>
            </form>
            <!-- Form End -->
        </div>
    </div>
</x-app-layout>
