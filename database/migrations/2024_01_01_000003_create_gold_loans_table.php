<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gold_loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_account_number')->unique(); // Auto-generated
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Branch user who created
            
            // Loan Details
            $table->decimal('total_loan_amount', 12, 2);
            $table->integer('total_ornaments')->default(0);
            $table->decimal('processing_fee', 8, 2)->default(150.00);
            $table->integer('tenure_months');
            $table->decimal('tax_amount', 10, 2)->default(0);
            
            // Payment Details
            $table->enum('payment_method', ['cash', 'online']);
            $table->string('account_number')->nullable();
            $table->string('locker_number')->nullable(); // For branch use only
            
            // Verification
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users');
            
            // Repayment
            $table->enum('repayment_frequency', ['monthly', 'quarterly', 'half_yearly', 'yearly'])->default('monthly');
            
            // Status
            $table->enum('status', ['draft', 'disbursed', 'active', 'closed', 'defaulted'])->default('draft');
            $table->timestamp('disbursed_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gold_loans');
    }
};

