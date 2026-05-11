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
            // Menghubungkan ke ID item di tabel transaction_items
            $table->foreignId('transaction_item_id')->constrained('transaction_items')->onDelete('cascade');

            // Kita simpan ID, Nama, dan Harganya (untuk sejarah/history)
            $table->foreignId('add_on_id')->constrained('add_ons');
            $table->string('name');
            $table->integer('price');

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
