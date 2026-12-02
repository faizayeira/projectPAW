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
        Schema::create('loyalty_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loyalty_account_id')->constrained('loyalty_accounts')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('order_id')->nullable()->constrained('orders')
                ->onUpdate('cascade')->onDelete('set null');
            $table->foreignId('reward_redemption_id')->nullable()->constrained('reward_redemptions')
                ->onUpdate('cascade')->onDelete('set null');
            $table->integer('points');
            $table->enum('type', ['earn', 'redeem', 'adjusment']);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loyalty_transactions');
    }
};
