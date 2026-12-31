<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'value',
        'min_purchase',
        'max_discount',
        'usage_limit',
        'used_count',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_purchase' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function validationError(float $subtotal): ?string
    {
        if (! $this->is_active) {
            return 'Voucher ini sudah tidak aktif.';
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return 'Masa berlaku voucher ini telah berakhir.';
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return 'Kuota penggunaan voucher ini telah habis.';
        }

        if ($subtotal < (float) $this->min_purchase) {
            return 'Minimum belanja untuk voucher ini adalah '.Money::format($this->min_purchase).'.';
        }

        return null;
    }

    public function isValidFor(float $subtotal): bool
    {
        return $this->validationError($subtotal) === null;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if (! $this->isValidFor($subtotal)) {
            return 0.0;
        }

        if ($this->type === 'percentage') {
            $discount = round($subtotal * ((float) $this->value / 100), 2);
            if ($this->max_discount !== null) {
                $discount = min($discount, (float) $this->max_discount);
            }
        } else {
            $discount = (float) $this->value;
        }

        return min($discount, $subtotal);
    }
}
