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
        Schema::create('ads_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('report_date');
            $table->string('ads_platform_name');
            $table->string('campaign_name');
            $table->unsignedBigInteger('cost')->default(0);
            $table->unsignedBigInteger('revenue')->default(0);
            $table->decimal('roas', 10, 2)->storedAs('CASE WHEN cost > 0 THEN revenue / cost ELSE 0 END');
            
            $table->unique(['report_date', 'ads_platform_name', 'campaign_name'], 'ads_reports_date_platform_campaign_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads_reports');
    }
};
