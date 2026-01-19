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
        Schema::create('loan_repayments', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->unique();
            $table->foreignId('loan_id')->constrained('loans');
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['cash', 'produce', 'bank_transfer', 'mobile_money']);
            $table->date('payment_date');
            $table->string('produce_type')->nullable();
            $table->decimal('produce_quantity', 8, 2)->nullable();
            $table->decimal('produce_price', 8, 2)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('received_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_repayments');
    }
};
