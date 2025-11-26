<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'mobile',
        'email',
        'address',
        'age',
        'gender',
        'date_of_joining',
    ];

    protected $casts = [
        'date_of_joining' => 'date',
    ];

    public function therapyInvoices(): HasMany
    {
        return $this->hasMany(TherapyInvoice::class);
    }

    public function medicineInvoices(): HasMany
    {
        return $this->hasMany(MedicineInvoice::class);
    }
}

