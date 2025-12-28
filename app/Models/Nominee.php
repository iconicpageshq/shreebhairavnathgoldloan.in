<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nominee extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'name',
        'mobile_number',
        'relationship',
        'address',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}

