<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
     * Tambah kolom payment_confirmed ke tabel orders.
     * Kolom ini di-set true oleh driver setelah menerima
     * pembayaran non-tunai (transfer / ewallet / qris).
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('payment_confirmed')
                  ->default(false)
                  ->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('payment_confirmed');
        });
    }
};