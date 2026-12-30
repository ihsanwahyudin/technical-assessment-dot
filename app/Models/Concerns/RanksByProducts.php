<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/** For models with a products() relation, such as Category and User. */
trait RanksByProducts
{
    /** Add products_count and put the models with the most products first. */
    public function scopeMostProducts(Builder $query): void
    {
        $query
            ->withCount('products')
            ->orderByDesc('products_count')
            ->orderBy('name');
    }
}
