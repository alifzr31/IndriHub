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
        Schema::create('online_sale_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('online_sale_id')->constrained()->cascadeOnDelete();
            $table->string('mp_product_name');
            $table->string('mp_variation_name')->nullable();
            $table->string('sku_ref')->nullable()->index();
            $table->integer('qty');
            $table->decimal('price', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('online_sale_items');
    }
};
