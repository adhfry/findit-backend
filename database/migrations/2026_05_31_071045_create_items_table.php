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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Siapa yang lapor
            $table->enum('tipe', ['kehilangan', 'ditemukan']);                       // Jenis laporan
            $table->string('nama_barang');                                           // Misal: "Dompet Pink", "Kucing Persia"
            $table->text('deskripsi');                                               // Ciri-ciri barang
            $table->string('lokasi');                                                // Lokasi terakhir hilang/ditemukan
            $table->date('tanggal');                                                 // Tanggal kejadian
            $table->string('foto')->nullable();                                      // Foto barang
            $table->enum('status', ['mencari', 'selesai'])->default('mencari');      // Selesai jika barang sudah kembali
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
