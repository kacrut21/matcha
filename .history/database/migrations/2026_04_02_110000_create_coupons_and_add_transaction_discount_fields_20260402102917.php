<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->decimal('amount', 12, 2)->default(0);
            $table->unsignedTinyInteger('auto_apply_day')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('coupon_id')->nullable()->after('member_id');
            $table->string('coupon_name')->nullable()->after('coupon_id');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('platform_fee');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['coupon_id', 'coupon_name', 'discount_amount']);
        });

        Schema::dropIfExists('coupons');
    }
};
