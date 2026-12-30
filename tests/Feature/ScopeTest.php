<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_returns_only_active_products(): void
    {
        $active = Product::factory()->create(['is_active' => true]);
        Product::factory()->create(['is_active' => false]);

        $this->assertSame([$active->id], Product::query()->active()->pluck('id')->all());
    }

    public function test_low_stock_includes_the_threshold_and_matches_is_low_stock(): void
    {
        $atThreshold = Product::factory()->create(['stock' => Product::LOW_STOCK_THRESHOLD]);
        $above = Product::factory()->create(['stock' => Product::LOW_STOCK_THRESHOLD + 1]);

        $this->assertSame([$atThreshold->id], Product::query()->lowStock()->pluck('id')->all());
        $this->assertTrue($atThreshold->isLowStock());
        $this->assertFalse($above->isLowStock());
    }

    public function test_product_scopes_can_be_combined_and_used_through_a_relation(): void
    {
        $user = User::factory()->create();
        $match = Product::factory()->for($user, 'creator')->create(['is_active' => true, 'stock' => 1]);
        Product::factory()->for($user, 'creator')->create(['is_active' => false, 'stock' => 1]);
        Product::factory()->create(['is_active' => true, 'stock' => 1]);

        $this->assertSame([$match->id], $user->products()->active()->lowStock()->pluck('id')->all());
    }

    public function test_most_products_ranks_categories_and_users_and_breaks_ties_by_name(): void
    {
        $user = User::factory()->create(['name' => 'Busy']);
        User::factory()->create(['name' => 'Idle B']);
        User::factory()->create(['name' => 'Idle A']);
        $category = Category::factory()->create(['name' => 'Used']);
        Category::factory()->create(['name' => 'Empty']);
        Product::factory()->count(2)->for($user, 'creator')->hasAttached($category)->create();

        $this->assertSame(['Busy' => 2, 'Idle A' => 0, 'Idle B' => 0], User::query()->mostProducts()->pluck('products_count', 'name')->all());
        $this->assertSame(['Used' => 2, 'Empty' => 0], Category::query()->mostProducts()->pluck('products_count', 'name')->all());
    }
}
