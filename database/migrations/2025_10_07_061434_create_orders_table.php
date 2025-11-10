<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('produk_id')->constrained()->onDelete('cascade');
        $table->string('nama_pemesan');
        $table->string('nama_penerima')->nullable();
        $table->string('alamat');
        $table->string('jenis_alamat')->nullable(); // rumah / kantor
        $table->string('no_telepon')->nullable();
        $table->integer('jumlah');
        $table->string('kurir');
        $table->string('metode_pembayaran');
        $table->integer('total_harga')->nullable();
        $table->enum('status', ['menunggu konfirmasi', 'menunggu', 'diterima', 'ditolak'])
      ->default('menunggu konfirmasi');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
