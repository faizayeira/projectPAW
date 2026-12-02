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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('pickup_slot_id')->constrained('pickup_slots')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('promotion_id')->nullable()->constrained('promotions')
                ->onUpdate('cascade')->onDelete('set null');
            $table->string('order_number')->unique();
            $table->enum('order_status', ['pending_payment', 'paid', 'processing',
                'ready_for_pickup', 'completed', 'cancelled', 'expired'])->default('pending_payment');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->text('notes')->nullable();
            $table->dateTime('expires_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
