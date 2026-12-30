<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductHasCategory;
use App\Models\ProductSpecification;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class ProductRelationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['name' => 'Product Creator']);
        $this->actingAs($this->user);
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
            'sku' => 'REL-001',
            'name' => 'Desk Lamp',
            'price' => '100000',
            'stock' => '10',
            'is_active' => '1',
            ...$overrides,
        ];
    }

    // Many to many: products and categories

    public function test_product_can_have_many_categories_and_a_category_many_products(): void
    {
        [$first, $second] = Category::factory()->count(2)->create();

        $this->post('/products', $this->payload(['categories' => [$first->id, $second->id]]))->assertSessionHasNoErrors();
        $this->post('/products', $this->payload(['sku' => 'REL-002', 'categories' => [$first->id]]))->assertSessionHasNoErrors();

        $this->assertCount(2, Product::query()->firstWhere('sku', 'REL-001')->categories);
        $this->assertSame(2, $first->products()->count());
        $this->assertSame(1, $second->products()->count());
    }

    public function test_update_replaces_the_selected_categories(): void
    {
        [$kept, $removed, $added] = Category::factory()->count(3)->create();
        $product = Product::factory()->hasAttached([$kept, $removed])->create();

        $this->put("/products/{$product->id}", $this->payload(['categories' => [$kept->id, $added->id]]))
            ->assertSessionHasNoErrors();

        $this->assertEqualsCanonicalizing([$kept->id, $added->id], $product->refresh()->categories->modelKeys());
    }

    public function test_product_with_two_categories_is_found_under_both_and_listed_once(): void
    {
        [$first, $second] = Category::factory()->count(2)->create();
        Product::factory()->hasAttached([$first, $second])->create();

        foreach ([$first, $second] as $category) {
            $this->assertSame(1, $this->get("/products?category={$category->id}")->viewData('products')->total());
        }

        $this->assertSame(1, $this->get('/products')->viewData('products')->total());
    }

    /** @return array<string, array{mixed, string}> */
    public static function invalidCategories(): array
    {
        return [
            'none' => [[], 'categories'],
            'missing' => [null, 'categories'],
            'not a list' => ['1', 'categories'],
            'unknown' => [[999999], 'categories.0'],
            'nested' => [[['1']], 'categories.0'],
        ];
    }

    #[DataProvider('invalidCategories')]
    public function test_invalid_categories_are_rejected_and_the_form_still_renders(mixed $categories, string $errorKey): void
    {
        $payload = $this->payload(['categories' => $categories]);

        $this->post('/products', $payload)->assertSessionHasErrors($errorKey);
        $this->from('/products/create')
            ->followingRedirects()
            ->post('/products', $payload)
            ->assertOk()
            ->assertSee('id="categories-note"', false);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_both_sides_use_the_pivot_model(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->hasAttached($category)->create();

        $this->assertInstanceOf(ProductHasCategory::class, $product->categories->first()->pivot);
        $this->assertInstanceOf(ProductHasCategory::class, $category->products->first()->pivot);

        $link = ProductHasCategory::query()->sole();
        $this->assertTrue($link->product->is($product));
        $this->assertTrue($link->category->is($category));
    }

    // One to many: a user and the products they created

    public function test_creator_is_the_logged_in_user_and_cannot_be_chosen(): void
    {
        $other = User::factory()->create();

        $this->post('/products', $this->payload(['created_by' => $other->id]))->assertSessionHasNoErrors();

        $this->assertTrue(Product::query()->sole()->creator->is($this->user));
        $this->assertSame(1, $this->user->products()->count());
        $this->assertSame(0, $other->products()->count());
    }

    public function test_editing_does_not_change_the_creator(): void
    {
        $creator = User::factory()->create();
        $product = Product::factory()->for($creator, 'creator')->create();

        $this->put("/products/{$product->id}", $this->payload(['created_by' => $this->user->id]))
            ->assertSessionHasNoErrors();

        $this->assertTrue($product->refresh()->creator->is($creator));
        $this->get("/products/{$product->id}")->assertSee($creator->name);
    }

    // One to one: a product and its specification

    public function test_specification_is_created_with_the_product(): void
    {
        $this->post('/products', $this->payload(['brand' => 'Summit', 'weight_grams' => '1500', 'warranty_months' => '12']));

        $product = Product::query()->sole();
        $this->assertSame('Summit', $product->specification->brand);
        $this->assertTrue($product->specification->product->is($product));
        $this->get("/products/{$product->id}")->assertSee('1,500 grams')->assertSee('12 months');
    }

    public function test_update_changes_the_same_specification_row(): void
    {
        $product = Product::factory()->create();
        $specificationId = $product->specification()->sole()->id;

        $this->put("/products/{$product->id}", $this->payload(['brand' => 'New Brand', 'weight_grams' => '']));

        $specification = ProductSpecification::query()->sole();
        $this->assertSame($specificationId, $specification->id);
        $this->assertSame('New Brand', $specification->brand);
        $this->assertNull($specification->weight_grams);
    }

    public function test_product_without_a_specification_can_be_shown_and_edited(): void
    {
        $product = Product::factory()->create();
        $product->specification()->delete();

        $this->get("/products/{$product->id}")->assertOk();
        $this->get("/products/{$product->id}/edit")->assertOk();
        $this->put("/products/{$product->id}", $this->payload(['brand' => 'Oakwood']))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('product_specifications', ['product_id' => $product->id, 'brand' => 'Oakwood']);
    }

    public function test_database_rejects_a_second_specification(): void
    {
        $product = Product::factory()->create();

        $this->expectException(UniqueConstraintViolationException::class);
        ProductSpecification::factory()->for($product)->create();
    }
}
