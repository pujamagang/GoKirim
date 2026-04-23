<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->string('resi')->nullable()->after('id');

            $table->float('distance')->nullable()->after('destination');

            $table->string('vehicle_type')->nullable()->after('distance');

        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->dropColumn(['resi', 'distance', 'vehicle_type']);

        });
    }
};
