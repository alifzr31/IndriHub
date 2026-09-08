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
        Schema::create('social_media_targets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('target_month');
            $table->string('social_media_platform_name');
            $table->unsignedBigInteger('target_audiences')->default(0);
            $table->unsignedBigInteger('target_visitors')->default(0);
            $table->unsignedBigInteger('target_uploads')->default(0);
            $table->unsignedBigInteger('target_likes')->default(0);

            $table->unique(['target_month', 'social_media_platform_name'], 'sm_targets_month_platform_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_media_targets');
    }
};
