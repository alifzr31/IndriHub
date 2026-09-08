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
        Schema::create('social_media_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('report_date');
            $table->string('social_media_platform_name');
            $table->string('source')->nullable();
            $table->unsignedBigInteger('audiences')->default(0);
            $table->unsignedBigInteger('visitors')->default(0);
            $table->unsignedBigInteger('uploads')->default(0);
            $table->unsignedBigInteger('likes')->default(0);
            $table->unsignedBigInteger('click_bio')->default(0);
            $table->unsignedBigInteger('impressions')->default(0);

            $table->unique(['report_date', 'social_media_platform_name'], 'sm_reports_date_platform_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_media_reports');
    }
};
