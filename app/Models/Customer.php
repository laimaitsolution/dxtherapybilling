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

