<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('kode_menu')->unique(); // ID / Kode Menu, misal: MN-001
            $table->string('gambar')->nullable();
            $table->string('nama_menu');
            $table->string('kategori');
            $table->integer('harga');
            $table->text('deskripsi');
            $table->string('level_pedas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};