<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Medicine extends Model
{
    protected $fillable = [
        'name',
        'company_name',
        'expiry_date',
        'price',
        'stock_quantity',
        'low_stock_threshold',
        'category',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(MedicineInvoiceItem::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->low_stock_threshold;
    }

    public function isExpired(): bool
    {
        return $this->expiry_date < Carbon::today();
    }

    public function isNearExpiry(int $days = 30): bool
    {
        return $this->expiry_date <= Carbon::today()->addDays($days) && !$this->isExpired();
    }
}

