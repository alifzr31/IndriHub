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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('category_id')->nullable()->constrained('product_categories', 'id')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('unit');
            $table->unsignedBigInteger('base_cost')->default(0);
            $table->decimal('marketplace_markup_percent', 5, 2)->default(0);
            $table->unsignedBigInteger('marketplace_cost')
                ->storedAs('base_cost + (base_cost * (marketplace_markup_percent / 100))');
            $table->unsignedBigInteger('offline_price')->nullable();
            $table->string('supplier')->nullable();
            $table->string('product_group')->nullable();
            $table->string('product_image_url')->nullable();
            $table->string('product_image_file')->nullable();
            $table->integer('stock_qty')->default(0);
            $table->dateTime('purchase_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
