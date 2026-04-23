<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            // ✅ FIX: Hapus ->after('email') karena kolom email tidak ada di tabel drivers
            if (!Schema::hasColumn('drivers', 'vehicle_type')) {
                $table->string('vehicle_type', 50)->nullable();
            }
            if (!Schema::hasColumn('drivers', 'plate_number')) {
                $table->string('plate_number', 20)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn(['vehicle_type', 'plate_number']);
        });
    }
};