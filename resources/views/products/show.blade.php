<x-layout :title="$product->name">
    <a class="back" href="{{ route('products.index') }}">Back to products</a>
    <div class="page-head">
        <h1>{{ $product->name }}</h1>
        <div class="actions">
            <a class="button" href="{{ route('products.edit', $product) }}">Edit</a>
            <x-delete-button :action="route('products.destroy', $product)" :name="$product->name"/>
        </div>
    </div>
    <dl class="panel details">
        <div><dt>Categories</dt><dd class="links">
            @foreach ($product->categories as $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}">{{ $category->name }}</a>
            @endforeach
        </dd></div>
        <div><dt>SKU</dt><dd>{{ $product->sku }}</dd></div>
        <div><dt>Price</dt><dd>{{ $product->formattedPrice() }}</dd></div>
        <div><dt>Stock</dt><dd @class(['low' => $product->isLowStock()])>{{ $product->stock }}</dd></div>
        <div><dt>Status</dt><dd><x-status :active="$product->is_active"/></dd></div>
        <div><dt>Description</dt><dd class="prose">{{ $product->description ?? 'No description yet.' }}</dd></div>
        <div><dt>Created by</dt><dd>{{ $product->creator->name }}</dd></div>
        <div><dt>Last updated</dt><dd>{{ $product->updated_at->timezone('Asia/Jakarta')->format('F j, Y, H:i') }} (Jakarta time)</dd></div>
    </dl>

    <h2 class="section-title">Specification</h2>
    <dl class="panel details">
        <div><dt>Brand</dt><dd>{{ $product->specification->brand ?? '–' }}</dd></div>
        <div><dt>Weight</dt><dd>{{ $product->specification->formattedWeight() ?? '–' }}</dd></div>
        <div><dt>Warranty</dt><dd>{{ $product->specification->formattedWarranty() ?? '–' }}</dd></div>
    </dl>
    <x-delete-dialog item="product"/>
</x-layout>
