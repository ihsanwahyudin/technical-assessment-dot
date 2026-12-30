<x-layout title="Categories">
    <div class="page-head">
        <h1>Categories</h1>
        <a class="button button-primary" href="{{ route('categories.create') }}">Add category</a>
    </div>
    <p class="page-note">A category that is still used by a product cannot be deleted.</p>

    <div class="panel panel-flush">
        @if ($categories->isEmpty())
            <div class="empty">
                <h2>No categories yet</h2>
                <p>Add a category to group your products.</p>
            </div>
        @else
            <table class="table">
                <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col" class="number">Products</th>
                    <th scope="col"><span class="sr-only">Actions</span></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td class="cell-main">
                            <a href="{{ route('products.index', ['category' => $category->id]) }}">{{ $category->name }}</a>
                        </td>
                        <td data-label="Products" class="number">{{ $category->products_count }}</td>
                        <td class="cell-actions">
                            <div class="actions">
                                <a class="button" href="{{ route('categories.edit', $category) }}">Edit<span class="sr-only"> {{ $category->name }}</span></a>
                                @if ($category->products_count > 0)
                                    <x-in-use-button
                                        :action="route('categories.destroy', $category)"
                                        :name="$category->name"
                                        :reason="trans_choice('categories.used_by', $category->products_count)"
                                        :message="trans_choice('categories.in_use', $category->products_count, ['name' => $category->name])"
                                        :link="route('products.index', ['category' => $category->id])"/>
                                @else
                                    <x-delete-button :action="route('categories.destroy', $category)" :name="$category->name"/>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{ $categories->links('components.pagination', ['item' => 'category']) }}
    <x-delete-dialog item="category"/>
    <x-in-use-dialog item="category" link-text="View products"/>
</x-layout>
