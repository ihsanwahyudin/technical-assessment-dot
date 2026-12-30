<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        $category = Category::factory()->create();

        return [
            'categories' => [$category->id],
            'sku' => 'ELC-100',
            'name' => 'Wireless Mouse',
            'description' => '2.4 GHz mouse',
            'price' => '150000',
            'stock' => '12',
            'is_active' => '1',
            'brand' => 'Prime',
            'weight_grams' => '90',
            'warranty_months' => '12',
            ...$overrides,
        ];
    }

    public function test_list_shows_products_with_their_category(): void
    {
        $product = Product::factory()->hasAttached(Category::factory()->state(['name' => 'Electronics']))
            ->create(['price' => 1250000]);

        $this->get('/products')
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('Electronics')
            ->assertSee('Rp 1,250,000');
    }

    public function test_list_does_not_run_one_query_per_product(): void
    {
        Product::factory()->count(10)->create();
        DB::enableQueryLog();

        $this->get('/products')->assertOk();

        // Count, products, their categories, their creators, and the filter options.
        $this->assertLessThanOrEqual(5, count(DB::getQueryLog()));
    }

    public function test_list_filters_by_keyword_and_category(): void
    {
        [$electronics, $sports] = Category::factory()->count(2)->create();
        Product::factory()->hasAttached($electronics)->create(['name' => 'Black Mouse', 'sku' => 'ELC-001']);
        Product::factory()->hasAttached($electronics)->create(['name' => 'Monitor', 'sku' => 'ELC-002']);
        Product::factory()->hasAttached($sports)->create(['name' => 'Toy Mouse', 'sku' => 'SPT-001']);

        $this->get("/products?search=mouse&category={$electronics->id}")
            ->assertSee('Black Mouse')->assertDontSee('ELC-002')->assertDontSee('Toy Mouse');

        $this->get('/products?search=spt-001')->assertSee('Toy Mouse')->assertDontSee('Black Mouse');
    }

    public function test_malformed_filters_are_ignored(): void
    {
        $product = Product::factory()->create();

        $this->get('/products?search[]=x&category=abc')->assertOk()->assertSee($product->name);
    }

    public function test_product_can_be_created(): void
    {
        $payload = $this->payload(['sku' => 'elc-100']);

        $this->post('/products', $payload)
            ->assertRedirect('/products')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'sku' => 'ELC-100', 'price' => 150000, 'stock' => 12, 'is_active' => true,
        ]);
    }

    /** @return array<string, array{string, mixed}> */
    public static function invalidValues(): array
    {
        return [
            'missing name' => ['name', ''],
            'negative warranty' => ['warranty_months', -1],
            'zero weight' => ['weight_grams', 0],
            'negative price' => ['price', -1],
            'decimal price' => ['price', '10.5'],
            'negative stock' => ['stock', -1],
            'sku with spaces' => ['sku', 'ELK 100'],
            'sku as array' => ['sku', ['x']],
        ];
    }

    #[DataProvider('invalidValues')]
    public function test_invalid_input_is_rejected(string $field, mixed $value): void
    {
        $this->post('/products', $this->payload([$field => $value]))->assertSessionHasErrors($field);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_sku_must_be_unique_but_can_be_kept_on_update(): void
    {
        $product = Product::factory()->create(['sku' => 'ELC-100']);
        Product::factory()->create(['sku' => 'ELC-200']);

        $this->post('/products', $this->payload())->assertSessionHasErrors('sku');
        $this->put("/products/{$product->id}", $this->payload(['sku' => 'ELC-200']))->assertSessionHasErrors('sku');
        $this->put("/products/{$product->id}", $this->payload())->assertSessionHasNoErrors();
    }

    public function test_detail_and_forms_render(): void
    {
        $product = Product::factory()->create();

        $this->get("/products/{$product->id}")->assertOk()->assertSee($product->sku)->assertSee($product->categories->first()->name);
        $this->get("/products/{$product->id}/edit")->assertOk()->assertSee($product->sku);
        $this->get('/products/create')->assertOk()->assertSee($product->categories->first()->name);
        $this->get('/products/999999')->assertNotFound();
        $this->get('/products/999999/edit')->assertNotFound();
        $this->put('/products/999999', $this->payload())->assertNotFound();
        $this->delete('/products/999999')->assertNotFound();
    }

    public function test_product_can_be_updated(): void
    {
        $product = Product::factory()->create(['is_active' => true]);

        $this->put("/products/{$product->id}", $this->payload([
            'name' => 'New Name', 'is_active' => '0',
        ]))->assertRedirect("/products/{$product->id}");

        $product->refresh();
        $this->assertSame('New Name', $product->name);
        $this->assertFalse($product->is_active);
    }

    public function test_product_can_be_deleted_without_deleting_its_category(): void
    {
        $product = Product::factory()->create();

        $this->delete("/products/{$product->id}")->assertRedirect('/products');

        $this->assertModelMissing($product);
        $this->assertDatabaseCount('categories', 1);
        $this->assertDatabaseCount('product_has_categories', 0);
        $this->assertDatabaseCount('product_specifications', 0);
    }

    public function test_product_text_is_escaped(): void
    {
        $product = Product::factory()->create(['name' => '<script>alert(1)</script>']);

        $this->get("/products/{$product->id}")->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $product = Product::factory()->create();

        $this->expectException(QueryException::class);
        $product->categories->first()->delete();
    }

    public function test_dashboard_shows_counts_per_category(): void
    {
        $category = Category::factory()->create(['name' => 'Sports']);
        Product::factory()->count(3)->hasAttached($category)->create(['stock' => 50]);
        Product::factory()->hasAttached($category)->create(['name' => 'Almost Gone', 'stock' => 1]);

        $this->get('/dashboard')->assertOk()
            ->assertSee('Sports')
            ->assertSee('Almost Gone')
            ->assertViewHas('productCount', 4);
    }

    public function test_seeder_can_run_twice_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $count = Product::query()->count();
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(25, $count);
        $this->assertDatabaseCount('products', 25);
        $this->assertDatabaseCount('categories', 6);
        $this->assertDatabaseCount('product_specifications', 25);
    }
}
