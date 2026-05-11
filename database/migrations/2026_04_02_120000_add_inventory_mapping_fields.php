<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ingredients', function (Blueprint $table) {
            $table->string('inventory_category')->default('other')->after('unit');
        });

        Schema::table('add_ons', function (Blueprint $table) {
            $table->string('inventory_mode')->default('add')->after('category');
            $table->unsignedBigInteger('ingredient_id')->nullable()->after('inventory_mode');
            $table->integer('ingredient_amount')->nullable()->after('ingredient_id');
        });

        Schema::table('transaction_item_addons', function (Blueprint $table) {
            $table->string('category')->nullable()->after('name');
            $table->string('inventory_mode')->nullable()->after('category');
            $table->unsignedBigInteger('ingredient_id')->nullable()->after('inventory_mode');
            $table->integer('ingredient_amount')->nullable()->after('ingredient_id');
        });

        DB::table('add_ons')
            ->whereIn('category', ['susu', 'matcha_base', 'sweetener'])
            ->update(['inventory_mode' => 'replace']);

        DB::table('add_ons')
            ->where('category', 'topping')
            ->update(['inventory_mode' => 'add']);
    }

    public function down(): void
    {
        Schema::table('transaction_item_addons', function (Blueprint $table) {
            $table->dropColumn(['category', 'inventory_mode', 'ingredient_id', 'ingredient_amount']);
        });

        Schema::table('add_ons', function (Blueprint $table) {
            $table->dropColumn(['inventory_mode', 'ingredient_id', 'ingredient_amount']);
        });

        Schema::table('ingredients', function (Blueprint $table) {
            $table->dropColumn('inventory_category');
        });
    }
};
