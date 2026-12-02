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
        Schema::create('stock_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('product_id')->constrained('products')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->unsignedInteger('quantity');
            $table->enum('status', ['active', 'committed', 'released', 'expired'])
                ->default('active');
            $table->dateTime('reserved_at');
            $table->dateTime('expires_at');
            $table->dateTime('released_at')->nullable();
            $table->dateTime('commited_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_reservations');
    }
};
