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
        Schema::table('rewards', function (Blueprint $table) {
            $table->enum('reward_type', ['product', 'voucher'])->default('product')->after('description');
            $table->enum('discount_type', ['fixed', 'percentage'])->nullable()->after('reward_type');
            $table->decimal('discount_value', 12, 2)->nullable()->after('discount_type');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('reward_redemption_id')
                ->nullable()
                ->after('promotion_id')
                ->constrained('reward_redemptions')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reward_redemption_id');
        });

        Schema::table('rewards', function (Blueprint $table) {
            $table->dropColumn(['reward_type', 'discount_type', 'discount_value']);
        });
    }
};
