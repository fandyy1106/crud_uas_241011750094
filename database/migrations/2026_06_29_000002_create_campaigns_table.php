<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->string('id_campaign', 20)->primary();
            $table->string('gambar')->nullable();
            $table->string('nama_produk', 100);
            $table->string('platform', 100);
            $table->string('durasi', 50);
            $table->decimal('biaya', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
