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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('description')->nullable();
            $table->enum('discount_type', ['persen', 'nominal']);
            $table->decimal('discount_value', 10, 2);
            $table->integer('quota')->default(100);
            $table->integer('used_count')->default(0);
            $table->decimal('min_order', 12, 2)->default(0);
            $table->date('expired_at');
            $table->string('status')->default('aktif'); // aktif | expired | habis
            $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
