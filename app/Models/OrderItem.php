<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_product';

    protected $fillable = [
        'order_id',
        'product_id',
        'store_id',
        'product_name',
        'product_image',
        'unit_price',
        'quantity',
        'subtotal',
        'item_status',
        'tracking_number',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function statusEnum(): OrderStatus
    {
        return OrderStatus::fromLegacy($this->item_status);
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return Money::format($this->unit_price);
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return Money::format($this->subtotal);
    }

    public function getImageUrlAttribute(): string
    {
        $image = $this->product_image ?: $this->product?->image;

        if ($image) {
            if (Storage::disk('public')->exists($image)) {
                return asset('storage/'.$image);
            }
            if (file_exists(public_path('images/'.$image))) {
                return asset('images/'.$image);
            }
        }

        return $this->product?->image_url ?? '';
    }
}
