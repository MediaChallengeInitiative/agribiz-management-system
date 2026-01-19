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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('national_id')->unique();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('position');
            $table->string('department')->nullable();
            $table->foreignId('branch_id')->constrained('branches');
            $table->decimal('base_salary', 10, 2);
            $table->date('hire_date');
            $table->date('termination_date')->nullable();
            $table->enum('status', ['active', 'terminated', 'suspended'])->default('active');
            $table->string('photo_path')->nullable();
            $table->timestamps();
            
            $table->index(['employee_number', 'national_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
