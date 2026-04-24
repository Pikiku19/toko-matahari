<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');                   // Tanggal transaksi
            $table->foreignId('produk_id')             // Foreign key ke tabel produks
                  ->constrained('produks')
                  ->onDelete('cascade');               // Hapus transaksi jika produk dihapus
            $table->integer('jumlah_beli');            // Kuantitas yang dibeli
            $table->decimal('total_harga', 15, 2);     // Hasil otomatis: harga × jumlah
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};