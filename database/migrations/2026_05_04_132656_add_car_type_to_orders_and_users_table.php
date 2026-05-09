<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom car_type di tabel orders (tipe mobil yang dipesan customer)
        Schema::table('orders', function (Blueprint $table) {
            // 'standar' = maks 4 penumpang, 'xl' = maks 6-7 penumpang
            // null = tidak relevan (motor / kirim barang tanpa preferensi)
            $table->enum('car_type', ['standar', 'xl'])->nullable()->after('vehicle_type');
        });

        // Kolom car_type di tabel users (tipe mobil yang dimiliki driver)
        Schema::table('users', function (Blueprint $table) {
            $table->enum('car_type', ['standar', 'xl'])->nullable()->after('vehicle_type');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('car_type');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('car_type');
        });
    }
};