<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_po')->unique();                       // PO-202611-0001
            $table->unsignedBigInteger('prediksi_id')->nullable()->index(); // asal hasil forecast
            $table->string('kode_barang')->index();
            $table->string('pemasok');
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_beli', 15, 2);
            $table->decimal('total_harga', 15, 2);
            $table->date('tanggal_pemesanan');                          // diisi otomatis, tidak bisa diubah
            $table->text('catatan')->nullable();
            $table->string('status')->default('dipesan');               // dipesan | direalisasi
            $table->timestamp('direalisasi_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
