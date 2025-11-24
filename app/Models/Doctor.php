<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'education',
        'professional_background',
        'mobile',
        'email',
        'designation',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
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

