<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
       $orders = Order::with('user', 'produk')
        ->latest()
        ->get();

    return view('seller.pesanan', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function store(Request $request)
    {
        // 
    }

    public function show(string $id)
    {
      //
    }

    public function edit(string $id)
    {
       //
    }

    public function update(Request $request, string $id)
    {
       //
    }

    public function destroy(string $id)
    {
       //
    }
}
