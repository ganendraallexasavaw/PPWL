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
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('kode_buku')->unique()->nullable();
            $table->string('judul');
            $table->string('penulis');
            $table->string('kategori')->default('Umum');
            $table->integer('tahun_terbit')->nullable();
            $table->integer('stok')->default(1);
            $table->integer('harga')->default(0);
            $table->string('rak')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
