<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

// created_by is left out on purpose: it is set from the logged-in user, never from input.
#[Fillable(['sku', 'name', 'description', 'price', 'stock', 'is_active'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $table = 'products';

    public const LOW_STOCK_THRESHOLD = 5;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Many to many, through the product_has_categories pivot table.
     *
     * @return BelongsToMany<Category, $this>
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'product_has_categories')
            ->using(ProductHasCategory::class)
            ->orderBy('name');
    }

    /**
     * One to many (inverse): the user who created this product.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * One to one. Products from before this table existed get an empty specification.
     *
     * @return HasOne<ProductSpecification, $this>
     */
    public function specification(): HasOne
    {
        return $this->hasOne(ProductSpecification::class)->withDefault();
    }

    /** @param  Builder<Product>  $query */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /** @param  Builder<Product>  $query */
    public function scopeLowStock(Builder $query): void
    {
        $query->where('stock', '<=', self::LOW_STOCK_THRESHOLD);
    }

    /**
     * Filter by a name/SKU keyword and by category. Empty values are ignored.
     *
     * @param  Builder<Product>  $query
     */
    public function scopeFilter(Builder $query, string $search, ?int $categoryId): void
    {
        $query
            ->when(!empty($search), fn (Builder $query) => $query->where(
                fn (Builder $query) => $query
                    ->whereLike('name', "%{$search}%")
                    ->orWhereLike('sku', "%{$search}%")
            ))
            ->when(!empty($categoryId), fn (Builder $query) => $query->whereRelation('categories', 'categories.id', $categoryId));
    }

    public function isLowStock(): bool
    {
        return $this->stock <= self::LOW_STOCK_THRESHOLD;
    }

    public function formattedPrice(): string
    {
        return 'Rp '.number_format($this->price, 0, '.', ',');
    }
}
