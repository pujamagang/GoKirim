<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'notes')) {
                $table->text('notes')->nullable()->after('receiver_name');
            }
            if (!Schema::hasColumn('orders', 'service_type')) {
                $table->string('service_type')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('orders', 'item_name')) {
                $table->string('item_name')->nullable()->after('destination');
            }
            if (!Schema::hasColumn('orders', 'receiver_name')) {
                $table->string('receiver_name')->nullable()->after('item_name');
            }
            if (!Schema::hasColumn('orders', 'vehicle_type')) {
                $table->string('vehicle_type')->nullable()->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('orders', 'notes')         ? 'notes'         : null,
                Schema::hasColumn('orders', 'service_type')  ? 'service_type'  : null,
                Schema::hasColumn('orders', 'item_name')     ? 'item_name'     : null,
                Schema::hasColumn('orders', 'receiver_name') ? 'receiver_name' : null,
                Schema::hasColumn('orders', 'vehicle_type')  ? 'vehicle_type'  : null,
            ]));
        });
    }
};