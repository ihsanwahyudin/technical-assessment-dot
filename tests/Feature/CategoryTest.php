<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_list_shows_categories_with_their_product_count(): void
    {
        $category = Category::factory()->create(['name' => 'Electronics']);
        Product::factory()->count(3)->hasAttached($category)->create();

        $response = $this->get('/categories')->assertOk()->assertSee('Electronics');

        $this->assertSame(3, $response->viewData('categories')->first()->products_count);
    }

    public function test_only_empty_categories_offer_a_delete_form(): void
    {
        $empty = Category::factory()->create();
        $used = Product::factory()->create()->categories->first();

        $this->get('/categories')
            ->assertSee('data-confirm="'.$empty->name.'"', false)
            ->assertDontSee('data-confirm="'.$used->name.'"', false);
    }

    public function test_used_category_explains_why_it_cannot_be_deleted(): void
    {
        $category = Category::factory()->create(['name' => 'Electronics']);
        Product::factory()->hasAttached($category)->create();

        $this->get('/categories')
            ->assertSee('Used by 1 product"', false)
            ->assertSee('"Electronics" is still used by 1 product. Choose another category for it first.');

        Product::factory()->hasAttached($category)->create();

        $this->get('/categories')
            ->assertSee('Used by 2 products"', false)
            ->assertSee('"Electronics" is still used by 2 products. Choose another category for them first.');
    }

    public function test_forms_render(): void
    {
        $category = Category::factory()->create();

        $this->get('/categories/create')->assertOk();
        $this->get("/categories/{$category->id}/edit")->assertOk()->assertSee($category->name);
        $this->get('/categories/999999/edit')->assertNotFound();
        $this->put('/categories/999999', ['name' => 'Missing'])->assertNotFound();
        $this->delete('/categories/999999')->assertNotFound();
    }

    public function test_category_can_be_created_and_used_by_the_product_form(): void
    {
        $this->post('/categories', ['name' => 'Automotive'])
            ->assertRedirect('/categories')
            ->assertSessionHas('success', 'Category "Automotive" was added.');

        $this->assertDatabaseHas('categories', ['name' => 'Automotive']);
        $this->get('/products/create')->assertSee('Automotive');
    }

    /** @return array<string, array{mixed}> */
    public static function invalidNames(): array
    {
        return [
            'empty' => [''],
            'only spaces' => ['   '],
            'too long' => [str_repeat('a', 101)],
            'array' => [['x']],
        ];
    }

    #[DataProvider('invalidNames')]
    public function test_invalid_name_is_rejected(mixed $name): void
    {
        $this->post('/categories', ['name' => $name])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 0);
    }

    public function test_name_must_be_unique_but_can_be_kept_on_update(): void
    {
        $category = Category::factory()->create(['name' => 'Electronics']);
        Category::factory()->create(['name' => 'Sports']);

        $this->post('/categories', ['name' => 'Electronics'])
            ->assertSessionHasErrors(['name' => 'The category name has already been taken.']);
        $this->put("/categories/{$category->id}", ['name' => 'Sports'])->assertSessionHasErrors('name');
        $this->put("/categories/{$category->id}", ['name' => 'Electronics'])->assertSessionHasNoErrors();
    }

    public function test_renaming_a_category_keeps_its_products(): void
    {
        $product = Product::factory()->create();
        $category = $product->categories->first();

        $this->put("/categories/{$category->id}", ['name' => 'New Name'])->assertRedirect('/categories');

        $this->assertSame(['New Name'], $product->refresh()->categories->pluck('name')->all());
    }

    public function test_empty_category_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $this->delete("/categories/{$category->id}")->assertRedirect('/categories')->assertSessionHas('success');

        $this->assertModelMissing($category);
    }

    public function test_category_with_products_is_not_deleted(): void
    {
        $product = Product::factory()->create();
        $category = $product->categories->first();

        $this->delete("/categories/{$category->id}")
            ->assertRedirect('/categories')
            ->assertSessionHas('error')
            ->assertSessionMissing('success');

        $this->assertModelExists($category);
        $this->assertModelExists($product);
    }
}
