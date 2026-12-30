<?php

namespace App\Models;

use Database\Factories\ProductSpecificationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['brand', 'weight_grams', 'warranty_months'])]
class ProductSpecification extends Model
{
    /** @use HasFactory<ProductSpecificationFactory> */
    use HasFactory;

    protected $table = 'product_specifications';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'weight_grams' => 'integer',
            'warranty_months' => 'integer',
        ];
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function formattedWeight(): ?string
    {
        return $this->weight_grams === null ? null : number_format($this->weight_grams, 0, '.', ',').' '.Str::plural('gram', $this->weight_grams);
    }

    public function formattedWarranty(): ?string
    {
        return match ($this->warranty_months) {
            null => null,
            0 => 'No warranty',
            default => $this->warranty_months.' '.Str::plural('month', $this->warranty_months),
        };
    }
}
