<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id('id_product');
            $table->string('nama_product');
            $table->integer('stok_kardus');
            $table->integer('isi_per_kardus');
            $table->integer('isi_saat_ini');
            $table->decimal('harga_beli', 12, 2);
            $table->decimal('modal_ecer', 12, 2);
            $table->decimal('harga_kardus', 12, 2);
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('harga_grosir', 12, 2);
            $table->decimal('keuntungan_perkardus', 12, 2);
            $table->decimal('keuntungan_satuan', 12, 2);
            $table->decimal('keuntungan_grosir', 12, 2);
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
