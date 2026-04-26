<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom bukti_pembayaran (path file) dan payment_proof_uploaded_at ke tabel payments.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Path file bukti pembayaran yang diupload customer (nullable)
            $table->string('bukti_pembayaran')->nullable()->after('status');

            // Timestamp ketika customer mengupload bukti
            $table->timestamp('payment_proof_uploaded_at')->nullable()->after('bukti_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['bukti_pembayaran', 'payment_proof_uploaded_at']);
        });
    }
};