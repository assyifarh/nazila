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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('transaction_id'); // Primary Key
            $table->dateTime('transaction_date')->nullable();
            $table->unsignedInteger('user_id')->nullable()->index(); // Relasi ke users
            $table->enum('type', ['income', 'expense'])->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('description', 255);
            $table->unsignedBigInteger('reference_id')->nullable(); // Referensi ke ID lain (misal sale_id)
            $table->string('reference_type', 50)->nullable(); // Tipe referensi (contoh: 'sales', 'returns')
            $table->timestamps(); // created_at dan updated_at otomatis

            $table->foreign('user_id')
                  ->references('user_id')
                  ->on('users')
                  ->nullOnDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
