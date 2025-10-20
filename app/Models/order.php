<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

   protected $fillable = [
    'user_id',
    'produk_id',
    'nama_pemesan',
    'nama_penerima',
    'alamat',
    'jenis_alamat',
    'no_telepon',
    'jumlah',
    'kurir',
    'metode_pembayaran',
    'total_harga',
    'status',
];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
