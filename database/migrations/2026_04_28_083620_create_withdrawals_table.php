<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('users')->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->string('bank_name');        // nama bank / e-wallet
            $table->string('account_number');   // nomor rekening
            $table->string('account_name');     // nama pemilik rekening
            $table->enum('status', ['pending', 'approved', 'rejected', 'transferred'])
                  ->default('pending');
            $table->text('notes')->nullable();              // catatan admin
            $table->timestamp('processed_at')->nullable();  // kapan diproses admin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};