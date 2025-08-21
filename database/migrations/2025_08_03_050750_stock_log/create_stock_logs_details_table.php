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
        Schema::create('stock_log', function (Blueprint $table) {
            $table->id('log_id');
            $table->unsignedInteger('product_id');
            $table->enum('change_type', ['purchase', 'sale', 'return', 'adjustment']);
            $table->integer('quantity_change');
            $table->text('note')->nullable();
            $table->timestamp('activity_date')->useCurrent();
            $table->timestamps();

            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_logs_details');
    }
};
