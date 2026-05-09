<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kapasitas penumpang maksimal untuk driver mobil
            // Default 4 (standar mobil biasa)
            $table->unsignedTinyInteger('max_passenger')->default(4)->after('vehicle_type');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('max_passenger');
        });
    }
};