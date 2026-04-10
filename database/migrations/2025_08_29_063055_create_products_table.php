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
        //sintaks dibawah untuk membuat table produk
        Schema::create('tb_product', function (Blueprint $table) {
            $table->id('id_product');
            $table->string('nama_product',150);
            $table->text('deskripsi');
            $table->integer('harga');
            $table->integer('kategori_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
