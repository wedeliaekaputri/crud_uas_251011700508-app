<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 10)->default('01');
            $table->string('divisi', 50);
            $table->string('posisi', 100);
            $table->text('deskripsi');
            $table->string('poin_1')->nullable();
            $table->string('poin_2')->nullable();
            $table->string('poin_3')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('careers');
    }
};
