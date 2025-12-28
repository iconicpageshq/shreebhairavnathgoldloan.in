<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ornaments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gold_loan_id')->constrained()->onDelete('cascade');
            $table->string('ornament_type'); // Ring, Necklace, Bangle, etc.
            $table->integer('quantity')->default(1);
            
            // Weight Details (in grams)
            $table->decimal('gross_weight', 10, 3);
            $table->decimal('stone_weight', 10, 3)->default(0);
            $table->decimal('net_weight', 10, 3);
            
            // Purity
            $table->decimal('purity_percentage', 5, 2); // e.g., 91.60, 99.99
            
            // Loan Calculation
            $table->decimal('ltv_rate', 8, 2); // Loan to Value rate
            $table->decimal('loan_amount', 12, 2);
            
            // Photos
            $table->json('photos')->nullable(); // Array of photo paths
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ornaments');
    }
};

