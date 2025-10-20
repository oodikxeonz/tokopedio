<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Tampilkan form pemesanan berdasarkan produk yang dipilih.
     */
    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        return view('order.show', compact('produk'));
    }

    /**
     * Simpan pesanan baru ke database.
     */
    public function store(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $data = $request->validate([
            'alamat' => 'required|string|max:500',
            'jumlah' => 'required|integer|min:1',
            'kurir' => 'required|in:JNE,JNT,SiCepat',
            'metode_pembayaran' => 'required|in:Transfer,E-Wallet,COD',
            'nama_penerima' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'jenis_alamat' => 'required|in:Rumah,Kantor',
        ]);

        $user = Auth::user();
        $nama_pemesan = $user ? $user->name : 'Guest';
        $total_harga = $produk->harga * $data['jumlah'];

        // Cek stok produk
        if ($produk->stok < $data['jumlah']) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        // Simpan pesanan dan kurangi stok dalam satu transaksi
        DB::transaction(function () use ($produk, $data, $nama_pemesan, $user, $total_harga) {
            Order::create([
                'user_id' => $user ? $user->id : null,
                'produk_id' => $produk->id,
                'nama_pemesan' => $nama_pemesan,
                'nama_penerima' => $data['nama_penerima'],
                'no_telepon' => $data['no_telepon'],
                'alamat' => $data['alamat'],
                'jenis_alamat' => $data['jenis_alamat'],
                'jumlah' => $data['jumlah'],
                'kurir' => $data['kurir'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'total_harga' => $total_harga,
                'status' => 'menunggu konfirmasi',
            ]);

            // Kurangi stok produk
            $produk->decrement('stok', $data['jumlah']);
        });

        return redirect()->route('orders.history')->with('success', 'Pesanan berhasil dibuat dan sedang diproses.');
    }

    /**
     * Menampilkan riwayat semua pesanan user yang login.
     */
    public function history()
    {
        $orders = Order::with('produk')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('order.history', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan tertentu.
     */
    public function detail($id)
    {
        $order = Order::with('produk')->findOrFail($id);
        return view('order.detail', compact('order'));
    }

    public function indexSeller()
{
    $orders = Order::with('produk')
        ->whereHas('produk', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->latest()
        ->get();

    return view('seller.pesanan', compact('orders'));
}



}
