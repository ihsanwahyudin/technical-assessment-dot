<x-layout title="Products">
    <div class="page-head">
        <h1>Products</h1>
        <a class="button button-primary" href="{{ route('products.create') }}">Add product</a>
    </div>

    <form class="filters" method="GET" action="{{ route('products.index') }}" role="search" autocomplete="off">
        <label class="sr-only" for="search">Search by name or SKU</label>
        <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Search by name or SKU">
        <label class="sr-only" for="category">Category</label>
        <select id="category" name="category">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="button" type="submit">Apply</button>
        @if (! empty($search) || ! empty($categoryId))
            <a class="button button-quiet" href="{{ route('products.index') }}">Reset</a>
        @endif
    </form>

    <div class="panel panel-flush">
        @if ($products->isEmpty())
            <div class="empty">
                <h2>No products found</h2>
                <p>{{ ! empty($search) || ! empty($categoryId) ? 'Change the keyword or category and try again.' : 'Add the first product to start the list.' }}</p>
            </div>
        @else
            <table class="table">
                <thead>
                <tr>
                    <th scope="col">Product</th>
                    <th scope="col">Categories</th>
                    <th scope="col">Created by</th>
                    <th scope="col" class="number">Price</th>
                    <th scope="col" class="number">Stock</th>
                    <th scope="col">Status</th>
                    <th scope="col"><span class="sr-only">Actions</span></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td class="cell-main">
                            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                            <span class="sub">{{ $product->sku }}</span>
                        </td>
                        <td data-label="Categories"><span>{{ $product->categories->pluck('name')->join(', ') }}</span></td>
                        <td data-label="Created by" class="cell-nowrap">{{ $product->creator->name }}</td>
                        <td data-label="Price" class="number">{{ $product->formattedPrice() }}</td>
                        <td data-label="Stock" @class(['number', 'low' => $product->isLowStock()])>{{ $product->stock }}</td>
                        <td data-label="Status"><x-status :active="$product->is_active"/></td>
                        <td class="cell-actions">
                            <div class="actions">
                                <a class="button" href="{{ route('products.edit', $product) }}">Edit<span class="sr-only"> {{ $product->name }}</span></a>
                                <x-delete-button :action="route('products.destroy', $product)" :name="$product->name"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{ $products->links('components.pagination', ['item' => 'product']) }}
    <x-delete-dialog item="product"/>
</x-layout>
