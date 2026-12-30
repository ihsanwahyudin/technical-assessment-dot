<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class CategoryController extends Controller
{
    private const PER_PAGE = 10;

    public function index(): View
    {
        $categories = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->paginate(self::PER_PAGE);

        return view('categories.index', ['categories' => $categories]);
    }

    public function create(): View
    {
        $category = new Category;

        return view('categories.create', ['category' => $category]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = Category::query()->create($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', __('categories.created', ['name' => $category->name]));
    }

    public function edit(string $id): View
    {
        $category = Category::query()->findOrFail($id);

        return view('categories.edit', ['category' => $category]);
    }

    public function update(CategoryRequest $request, string $id): RedirectResponse
    {
        $category = Category::query()->findOrFail($id);
        $category->update($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', __('categories.updated', ['name' => $category->name]));
    }

    public function destroy(string $id): RedirectResponse
    {
        $category = Category::query()->findOrFail($id);

        // The foreign key also blocks this; checking first gives a readable message.
        if ($category->products()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', __('categories.has_products', ['name' => $category->name]));
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', __('categories.deleted', ['name' => $category->name]));
    }
}
