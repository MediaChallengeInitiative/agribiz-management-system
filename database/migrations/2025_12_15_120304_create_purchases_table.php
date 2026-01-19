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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_number')->unique();
            $table->foreignId('farmer_id')->constrained('farmers');
            $table->foreignId('branch_id')->constrained('branches');
            $table->foreignId('produce_type_id')->constrained('produce_types');
            $table->decimal('quantity', 10, 2);
            $table->decimal('unit_price', 8, 2);
            $table->decimal('total_amount', 10, 2);
            $table->date('purchase_date');
            $table->string('receipt_number')->nullable();
            $table->boolean('linked_to_loan')->default(false);
            $table->foreignId('loan_id')->nullable()->constrained('loans');
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['purchase_number', 'farmer_id', 'purchase_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
