<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'photo',
        'name',
        'mobile_number',
        'address',
        'permanent_address',
        'pan_card',
        'pan_card_file',
        'adhaar_card',
        'adhaar_card_file',
        'driving_license',
        'driving_license_file',
        'occupation',
        'income',
        'marital_status',
    ];

    protected $casts = [
        'income' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($customer) {
            if (empty($customer->customer_id)) {
                $customer->customer_id = 'CUST' . str_pad(
                    (Customer::withTrashed()->max('id') ?? 0) + 1,
                    6,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });
    }

    public function nominees()
    {
        return $this->hasMany(Nominee::class);
    }

    public function goldLoans()
    {
        return $this->hasMany(GoldLoan::class);
    }
}

