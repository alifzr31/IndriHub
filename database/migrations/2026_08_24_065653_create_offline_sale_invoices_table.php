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
        Schema::create('offline_sale_invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // TIDAK ADA UNIQUE LAGI: 1 Penjualan bisa punya maksimal 2 Invoice (DP & Pelunasan)
            $table->foreignUuid('offline_sale_id')->constrained('offline_sales')->cascadeOnDelete();

            // Nomor invoice murni berlanjut (Contoh: INV-260824-0005, INV-260824-0006)
            $table->string('invoice_number')->unique();

            // Penanda: 1 = DP/Bayar Awal, 2 = Pelunasan
            $table->tinyInteger('payment_sequence')->default(1);

            // Tipe cetak: 'dp', 'pelunasan', atau 'lunas_langsung'
            $table->string('invoice_type');

            // --- KOMPONEN ANGKA CETAK PDF ---
            $table->unsignedBigInteger('total_amount'); // Grand Total Pesanan
            $table->unsignedBigInteger('previous_paid_amount')->default(0); // DP Sebelumnya (Jika ada)
            $table->unsignedBigInteger('current_paid_amount'); // Uang yang dibayarkan SAAT INI

            // --- REKAPAN YANG DIHASILKAN (Bisa dihitung on-the-fly, tapi disimpan untuk history valid jika logic berubah)
            $table->unsignedBigInteger('total_paid_so_far')->storedAs('previous_paid_amount + current_paid_amount');
            $table->unsignedBigInteger('balance_due')->storedAs('total_amount - (previous_paid_amount + current_paid_amount)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offline_sale_invoices');
    }
};
