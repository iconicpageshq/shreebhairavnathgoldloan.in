<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoldLoan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'loan_account_number',
        'customer_id',
        'user_id',
        'total_loan_amount',
        'total_ornaments',
        'processing_fee',
        'tenure_months',
        'tax_amount',
        'payment_method',
        'account_number',
        'locker_number',
        'is_verified',
        'verified_at',
        'verified_by',
        'repayment_frequency',
        'status',
        'disbursed_at',
    ];

    protected $casts = [
        'total_loan_amount' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'disbursed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($loan) {
            if (empty($loan->loan_account_number)) {
                $loan->loan_account_number = 'GL' . date('Y') . str_pad(
                    (GoldLoan::withTrashed()->max('id') ?? 0) + 1,
                    6,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function ornaments()
    {
        return $this->hasMany(Ornament::class);
    }

    public function repaymentSchedules()
    {
        return $this->hasMany(RepaymentSchedule::class);
    }

    public function calculateTotalLoanAmount()
    {
        $this->total_loan_amount = $this->ornaments()->sum('loan_amount');
        $this->total_ornaments = $this->ornaments()->count();
        $this->save();
    }
}

