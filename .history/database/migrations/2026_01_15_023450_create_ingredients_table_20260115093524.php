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
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama bahan (Susu, Bubuk Matcha)
            $table->string('unit'); // Satuan (Gram, Liter, Pcs)
            $table->integer('stock')->default(0); // Stok saat ini
            $table->integer('min_stock')->default(0); // Batas minimal stok untuk peringatan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
