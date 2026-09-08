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
        Schema::table('online_sale_items', function (Blueprint $table) {
            $table->integer('cancelled_qty')->default(0)->after('qty');
            $table->string('cancel_reason')->nullable()->after('cancelled_qty');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('online_sale_items', function (Blueprint $table) {
            $table->dropColumn(['cancelled_qty', 'cancel_reason']);
        });
    }
};
