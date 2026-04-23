<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // sender_type: membedakan apakah pengirim 'driver' atau 'user'
            if (!Schema::hasColumn('messages', 'sender_type')) {
                $table->string('sender_type')->default('user')->after('sender_id');
            }
            // is_read: untuk badge notif belum dibaca
            if (!Schema::hasColumn('messages', 'is_read')) {
                $table->boolean('is_read')->default(false)->after('message');
            }
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn(['sender_type', 'is_read']);
        });
    }
};