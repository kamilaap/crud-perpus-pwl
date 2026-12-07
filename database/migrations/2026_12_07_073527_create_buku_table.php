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
        $table->char('kd_buku', 10)->primary();
        $table->string('judul_buku', 150);
        $table->year('tahun_terbit');
        $table->char('kd_kategori', 5);
        $table->string('foto')->nullable();
        $table->timestamps();
        $table->foreign('kd_kategori')->references('kd_kategori')->on('kategori');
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
