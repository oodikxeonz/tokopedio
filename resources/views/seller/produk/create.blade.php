<x-app-layout>
    <div class="p-8 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen flex justify-center">
        <div class="w-full max-w-lg p-8 rounded-2xl bg-white shadow-md border border-purple-100 text-gray-800">
            <h1 class="font-bold text-2xl mb-6 text-center text-purple-700">Tambah Produk</h1>

            <!-- Form Start -->
            <form action="{{ route('seller.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col space-y-5">
                @csrf

                <!-- Nama Produk -->
                <div>
                    <label for="nama" class="block mb-2 font-semibold text-gray-700">Nama Produk</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama produk"
                        class="w-full px-3 py-2 border rounded-lg bg-purple-50 border-purple-200 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:bg-white transition" />
                </div>

                <!-- Harga & Stok -->
                <div class="flex gap-4">
                    <div class="flex-1">
                        <label for="harga" class="block mb-2 font-semibold text-gray-700">Harga Produk</label>
                        <input type="number" id="harga" name="harga" placeholder="Masukkan harga produk"
                            class="w-full px-3 py-2 border rounded-lg bg-purple-50 border-purple-200 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:bg-white transition" />
                    </div>
                    <div class="flex-1">
                        <label for="stok" class="block mb-2 font-semibold text-gray-700">Stok Produk</label>
                        <input type="number" id="stok" name="stok" placeholder="Masukkan stok produk"
                            class="w-full px-3 py-2 border rounded-lg bg-purple-50 border-purple-200 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:bg-white transition" />
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block mb-2 font-semibold text-gray-700">Status Produk</label>
                    <select id="status" name="status"
                        class="w-full px-3 py-2 border rounded-lg bg-purple-50 border-purple-200 text-gray-800 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:bg-white transition">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Tidak Aktif</option>
                    </select>
                </div>

                <!-- Gambar -->
                <div>
                    <label for="gambar" class="block mb-2 font-semibold text-gray-700">Gambar Produk</label>
                    <input type="file" id="gambar" name="gambar"
                        class="w-full text-gray-700 file:rounded-lg file:border-0 file:bg-purple-200 file:text-purple-700 hover:file:bg-purple-300 transition" />
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="deskripsi" class="block mb-2 font-semibold text-gray-700">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan Deskripsi Produk" rows="4"
                        class="w-full px-3 py-2 border rounded-lg bg-purple-50 border-purple-200 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:bg-white resize-none transition"></textarea>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-gradient-to-r from-indigo-400 to-purple-400 hover:from-indigo-500 hover:to-purple-500 px-6 py-2 rounded-lg text-white font-semibold shadow-md transition duration-300">
                        Simpan
                    </button>
                </div>
            </form>
            <!-- Form End -->
        </div>
    </div>
</x-app-layout>
