<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
     protected $table = 'produks';
    protected $fillable =
     ['nama', 
     'deskripsi', 
     'harga', 
     'stok', 
     'status',
    'gambar'
];

public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
