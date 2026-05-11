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
        Schema::create('transaction_item_addons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_item_id'); // Hanya simpan ID saja
            $table->unsignedBigInteger('add_on_id');          // Hanya simpan ID saja
            $table->string('name');                            // Nama addon saat dibeli
            $table->integer('price');                          // Harga addon saat dibeli
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_item_addons');
    }
};
