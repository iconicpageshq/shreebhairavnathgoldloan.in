<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_id')->unique(); // Auto-generated customer ID
            $table->string('name');
            $table->string('mobile_number', 15);
            $table->text('address');
            $table->text('permanent_address');
            
            // KYC Details
            $table->string('pan_card')->nullable();
            $table->string('pan_card_file')->nullable();
            $table->string('adhaar_card')->nullable();
            $table->string('adhaar_card_file')->nullable();
            $table->string('driving_license')->nullable();
            $table->string('driving_license_file')->nullable();
            
            // Additional Details
            $table->string('occupation')->nullable();
            $table->decimal('income', 12, 2)->nullable();
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};

