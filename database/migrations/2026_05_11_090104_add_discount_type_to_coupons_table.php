<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // per_transaction = potongan flat untuk keseluruhan transaksi
            // per_item = potongan dikalikan jumlah cup/item
            $table->string('discount_type')->default('per_transaction')->after('amount');
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn('discount_type');
        });
    }
};
