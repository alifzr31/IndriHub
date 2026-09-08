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
        Schema::create('campaign_products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('marketplace_product_mapping_id')->constrained()->cascadeOnDelete();
            $table->decimal('initial_normal_price', 12, 2);
            $table->decimal('discount_percent', 5, 2);
            $table->decimal('promo_price', 12, 2);
            $table->integer('promo_stock')->default(0);
            $table->integer('max_purchase')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_products');
    }
};
