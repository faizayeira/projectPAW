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
        Schema::create('reward_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loyalty_account_id')->constrained('loyalty_accounts')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('reward_id')->constrained('rewards')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->unsignedInteger('points_spent');
            $table->enum('status', ['pending', 'approved', 'completed', 'cancelled'])
                ->default('pending');
            $table->dateTime('redeemed_at');
            $table->foreignId('processed_by')->nullable()->constrained('users')
                ->onUpdate('cascade')->onDelete('set null'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reward_redemptions');
    }
};
