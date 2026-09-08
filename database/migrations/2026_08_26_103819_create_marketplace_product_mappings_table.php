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
        Schema::create('marketplace_product_mappings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('marketplace_store_channel_id');
            $table->foreign('marketplace_store_channel_id', 'fk_mp_mapping_channel')
                ->references('id')
                ->on('marketplace_store_channels')
                ->cascadeOnDelete();
            $table->foreignUuid('product_id')->constrained()->cascadeOnDelete();
            $table->string('mp_product_code');
            $table->string('mp_variation_code');
            $table->string('mp_product_name');
            $table->string('mp_variation_rules')->nullable();
            $table->string('mp_sku')->nullable()->index();
            $table->integer('bundling_qty')->default(1);
            $table->integer('minimum_purchase')->default(1);
            $table->decimal('add_cost', 12, 2)->default(0);
            $table->decimal('admin_fee', 12, 2)->default(0);
            $table->decimal('mp_normal_price', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_product_mappings');
    }
};
