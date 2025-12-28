<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ornament extends Model
{
    use HasFactory;

    protected $fillable = [
        'gold_loan_id',
        'ornament_type',
        'quantity',
        'gross_weight',
        'stone_weight',
        'net_weight',
        'purity_percentage',
        'ltv_rate',
        'loan_amount',
        'photos',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'gross_weight' => 'decimal:3',
        'stone_weight' => 'decimal:3',
        'net_weight' => 'decimal:3',
        'purity_percentage' => 'decimal:2',
        'ltv_rate' => 'decimal:2',
        'loan_amount' => 'decimal:2',
        'photos' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($ornament) {
            // Auto-calculate net weight
            $ornament->net_weight = $ornament->gross_weight - $ornament->stone_weight;
            
            // Auto-calculate loan amount: (LTV × Net Weight × Purity%) = Loan Amount
            $ornament->loan_amount = ($ornament->ltv_rate * $ornament->net_weight * $ornament->purity_percentage) / 100;
        });

        static::saved(function ($ornament) {
            // Update total loan amount in gold_loan
            $ornament->goldLoan->calculateTotalLoanAmount();
        });

        static::deleted(function ($ornament) {
            // Update total loan amount in gold_loan
            $ornament->goldLoan->calculateTotalLoanAmount();
        });
    }

    public function goldLoan()
    {
        return $this->belongsTo(GoldLoan::class);
    }
}

