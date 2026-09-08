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
        Schema::create('online_sales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('marketplace_store_channel_id')->constrained()->cascadeOnDelete();
            $table->string('order_number')->index();
            $table->string('status');
            $table->dateTime('payment_time')->nullable();
            $table->decimal('total_amount', 12, 2);
            $table->string('shipping_provider')->nullable();
            $table->string('receipt_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('online_sales');
    }
};
