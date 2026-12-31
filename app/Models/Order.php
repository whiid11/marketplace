<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'subtotal',
        'shipping_cost',
        'discount_amount',
        'voucher_code',
        'total',
        'status',
        'payment_method',
        'payment_status',
        'paid_at',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'shipping_method',
        'tracking_number',
        'notes',
        'stripe_session_id',
        'completed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ARK-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot(['id', 'store_id', 'product_name', 'product_image', 'unit_price', 'quantity', 'subtotal', 'item_status', 'tracking_number'])
            ->withTimestamps();
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusEnum(): OrderStatus
    {
        return OrderStatus::fromLegacy($this->status);
    }

    public function paymentMethodEnum(): PaymentMethod
    {
        return PaymentMethod::tryFrom($this->payment_method ?? '') ?? PaymentMethod::BANK_TRANSFER;
    }

    public function getFormattedTotalAttribute(): string
    {
        return Money::format($this->total);
    }

    /**
     * Synchronize overall order status based on all item fulfillment statuses.
     */
    public function syncStatusFromItems(): void
    {
        $items = $this->items()->get();
        if ($items->isEmpty()) {
            return;
        }

        if ($items->every(fn (OrderItem $i) => $i->item_status === OrderStatus::SHIPPED->value)) {
            $this->update(['status' => OrderStatus::SHIPPED->value]);
        } elseif ($items->contains(fn (OrderItem $i) => $i->item_status === OrderStatus::SHIPPED->value)) {
            $this->update(['status' => OrderStatus::SHIPPED->value]);
        } elseif ($items->every(fn (OrderItem $i) => $i->item_status === OrderStatus::BEING_PACKED->value)) {
            if ($this->statusEnum() === OrderStatus::PAID) {
                $this->update(['status' => OrderStatus::BEING_PACKED->value]);
            }
        }
    }
}
