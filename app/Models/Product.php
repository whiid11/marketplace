<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use HasFactory, Searchable, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'image',
        'user_id',
        'seller_id',
        'store_id',
        'category_id',
        'category',
        'status',
        'rejection_reason',
        'quantity',
        'weight_grams',
        'sold_count',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quantity' => 'integer',
            'weight_grams' => 'integer',
            'sold_count' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = static::generateUniqueSlug($product->name);
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $counter = 1;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    /**
     * Limit Laravel Scout searchable fields to relevant attributes only.
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return $this->status === ProductStatus::APPROVED->value && is_null($this->deleted_at);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function categoryModel()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class)
            ->withPivot(['quantity', 'unit_price', 'subtotal', 'store_id', 'product_name', 'item_status', 'tracking_number'])
            ->withTimestamps();
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', ProductStatus::APPROVED->value);
    }

    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    public function isApproved(): bool
    {
        return $this->status === ProductStatus::APPROVED->value;
    }

    public function statusEnum(): ProductStatus
    {
        return ProductStatus::tryFrom($this->status ?? '') ?? ProductStatus::PENDING;
    }

    public function getFormattedPriceAttribute(): string
    {
        return Money::format($this->price);
    }

    public function getCategoryNameAttribute(): string
    {
        if ($this->relationLoaded('categoryModel') && $this->categoryModel) {
            return $this->categoryModel->name;
        }

        return ucwords((string) ($this->category ?: 'Lainnya'));
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            if (Storage::disk('public')->exists($this->image)) {
                return asset('storage/'.$this->image);
            }

            if (file_exists(public_path('images/'.$this->image))) {
                return asset('images/'.$this->image);
            }
        }

        return 'data:image/svg+xml;utf8,'.rawurlencode(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300"><rect width="400" height="300" fill="#EDF2F7"/><g fill="#94A3B8" transform="translate(160,110)"><rect x="8" y="16" width="64" height="48" rx="6" fill="none" stroke="#94A3B8" stroke-width="4"/><circle cx="28" cy="34" r="6"/><path d="M12 58 L32 40 L46 52 L56 44 L68 58 Z"/></g></svg>'
        );
    }
}
