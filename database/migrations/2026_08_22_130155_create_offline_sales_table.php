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
        Schema::create('offline_sales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('customer_id')->nullable()->constrained('customers', 'id')->nullOnDelete();
            $table->string('customer_name');
            $table->text('customer_phone_number')->nullable();
            $table->text('customer_phone_number_hash')->nullable();
            $table->text('customer_address')->nullable();
            $table->text('customer_address_hash')->nullable();
            $table->dateTime('transaction_date');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('grand_total')->default(0);
            $table->string('status')->default('baru'); // baru, diproses, selesai, batal
            // STATUS PEMBAYARAN DI TABEL INDUK (Memudahkan Filter)
            // Akan di-cast menjadi Enum: 'paid', 'partial', 'unpaid'
            $table->string('payment_status')->default('unpaid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offline_sales');
    }
};
