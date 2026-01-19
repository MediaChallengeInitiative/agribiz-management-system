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
        // Add indexes to farmers table
        Schema::table('farmers', function (Blueprint $table) {
            $table->index(['status', 'branch_id']);
            $table->index(['registration_date', 'branch_id']);
            $table->index(['created_at', 'branch_id']);
            $table->index('farmer_code');
        });

        // Add indexes to loans table
        Schema::table('loans', function (Blueprint $table) {
            $table->index(['status', 'branch_id']);
            $table->index(['due_date', 'status']);
            $table->index(['issue_date', 'branch_id']);
            $table->index(['farmer_id', 'status']);
            $table->index(['created_at', 'branch_id']);
        });

        // Add indexes to loan_repayments table
        Schema::table('loan_repayments', function (Blueprint $table) {
            $table->index(['loan_id', 'payment_date']);
            $table->index('payment_date');
        });

        // Add indexes to purchases table
        Schema::table('purchases', function (Blueprint $table) {
            $table->index(['purchase_date', 'branch_id']);
            $table->index(['farmer_id', 'purchase_date']);
            $table->index('created_at');
        });

        // Add indexes to sales table
        Schema::table('sales', function (Blueprint $table) {
            $table->index(['sale_date', 'branch_id']);
            $table->index(['produce_type_id', 'sale_date']);
            $table->index('created_at');
        });

        // Add indexes to employees table
        Schema::table('employees', function (Blueprint $table) {
            $table->index(['status', 'branch_id']);
            $table->index('hire_date');
            $table->index('employee_number');
        });

        // Add indexes to salary_payments table
        Schema::table('salary_payments', function (Blueprint $table) {
            $table->index(['employee_id', 'year', 'month']);
            $table->index('payment_date');
        });

        // Add indexes to inventory table
        Schema::table('inventory', function (Blueprint $table) {
            $table->index(['branch_id', 'produce_type_id']);
            $table->index(['available_quantity', 'minimum_stock']); // For low stock queries
        });

        // Add indexes to users table
        Schema::table('users', function (Blueprint $table) {
            $table->index(['branch_id', 'status']);
            $table->index('last_login');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove indexes from farmers table
        Schema::table('farmers', function (Blueprint $table) {
            $table->dropIndex(['status', 'branch_id']);
            $table->dropIndex(['registration_date', 'branch_id']);
            $table->dropIndex(['created_at', 'branch_id']);
            $table->dropIndex(['farmer_code']);
        });

        // Remove indexes from loans table
        Schema::table('loans', function (Blueprint $table) {
            $table->dropIndex(['status', 'branch_id']);
            $table->dropIndex(['due_date', 'status']);
            $table->dropIndex(['issue_date', 'branch_id']);
            $table->dropIndex(['farmer_id', 'status']);
            $table->dropIndex(['created_at', 'branch_id']);
        });

        // Remove indexes from loan_repayments table
        Schema::table('loan_repayments', function (Blueprint $table) {
            $table->dropIndex(['loan_id', 'payment_date']);
            $table->dropIndex(['payment_date']);
        });

        // Remove indexes from purchases table
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropIndex(['purchase_date', 'branch_id']);
            $table->dropIndex(['farmer_id', 'purchase_date']);
            $table->dropIndex(['created_at']);
        });

        // Remove indexes from sales table
        Schema::table('sales', function (Blueprint $table) {
            $table->dropIndex(['sale_date', 'branch_id']);
            $table->dropIndex(['produce_type_id', 'sale_date']);
            $table->dropIndex(['created_at']);
        });

        // Remove indexes from employees table
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex(['status', 'branch_id']);
            $table->dropIndex(['hire_date']);
            $table->dropIndex(['employee_number']);
        });

        // Remove indexes from salary_payments table
        Schema::table('salary_payments', function (Blueprint $table) {
            $table->dropIndex(['employee_id', 'year', 'month']);
            $table->dropIndex(['payment_date']);
        });

        // Remove indexes from inventory table
        Schema::table('inventory', function (Blueprint $table) {
            $table->dropIndex(['branch_id', 'produce_type_id']);
            $table->dropIndex(['available_quantity', 'minimum_stock']);
        });

        // Remove indexes from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['branch_id', 'status']);
            $table->dropIndex(['last_login']);
        });
    }
};
