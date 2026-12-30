<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

final class ProductController extends Controller
{
    private const PER_PAGE = 10;

    public function index(Request $request): View
    {
        // Anything that is not a plain string or integer is treated as "no filter".
        $search = is_string($request->query('search')) ? trim($request->query('search')) : '';
        $categoryId = filter_var($request->query('category'), FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE);

        // Eager load the relations so the table does not run extra queries per row.
        $products = Product::query()
            ->with(['categories', 'creator'])
            ->filter($search, $categoryId)
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $categories = $this->categories();

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'categoryId' => $categoryId,
        ]);
    }

    public function create(): View
    {
        $product = new Product(['stock' => 0, 'is_active' => true]);
        $categories = $this->categories();

        return view('products.create', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        // Three tables change together, so either all of them are saved or none.
        // Each model only takes the fields listed in its own #[Fillable].
        $product = DB::transaction(function () use ($user, $data) {
            // One to many: created_by is set to the logged-in user.
            $product = $user->products()->create($data);

            // Many to many: link the selected categories.
            $product->categories()->attach($data['categories']);

            // One to one: save the specification of this product.
            $product->specification()->create($data);

            return $product;
        });

        return redirect()
            ->route('products.index')
            ->with('success', __('products.created', ['name' => $product->name]));
    }

    public function show(string $id): View
    {
        $product = Product::query()
            ->with(['categories', 'creator', 'specification'])
            ->findOrFail($id);

        return view('products.show', ['product' => $product]);
    }

    public function edit(string $id): View
    {
        $product = Product::query()
            ->with(['categories', 'specification'])
            ->findOrFail($id);

        $categories = $this->categories();

        return view('products.edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    public function update(ProductRequest $request, string $id): RedirectResponse
    {
        $product = Product::query()->findOrFail($id);
        $data = $request->validated();

        DB::transaction(function () use ($product, $data) {
            $product->update($data);

            // Many to many: add newly selected categories and remove the unselected ones.
            $product->categories()->sync($data['categories']);

            // One to one: update the specification, or create it if there is none yet.
            $product->specification()->updateOrCreate([], $data);
        });

        return redirect()
            ->route('products.show', $product)
            ->with('success', __('products.updated', ['name' => $product->name]));
    }

    public function destroy(string $id): RedirectResponse
    {
        $product = Product::query()->findOrFail($id);
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', __('products.deleted', ['name' => $product->name]));
    }

    /** @return Collection<int, Category> */
    private function categories(): Collection
    {
        return Category::query()->orderBy('name')->get(['id', 'name']);
    }
}
