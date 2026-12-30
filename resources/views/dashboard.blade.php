<x-layout title="Dashboard">
    <div class="page-head">
        <h1>Dashboard</h1>
    </div>

    <dl class="stats">
        <div><dt>Total products</dt><dd>{{ $productCount }}</dd></div>
        <div><dt>Active products</dt><dd>{{ $activeCount }}</dd></div>
        <div><dt>Categories</dt><dd>{{ $categories->count() }}</dd></div>
    </dl>

    <div class="columns">
        <section class="panel">
            <h2>Products per category</h2>
            <ul class="rows">
                @forelse ($categories as $category)
                    <li>
                        <a href="{{ route('products.index', ['category' => $category->id]) }}">{{ $category->name }}</a>
                        <span class="number">{{ $category->products_count }}</span>
                    </li>
                @empty
                    <li class="muted">No categories yet.</li>
                @endforelse
            </ul>
        </section>
        <div class="stack">
        <section class="panel">
            <h2>Products per creator</h2>
            <ul class="rows">
                @foreach ($users as $user)
                    <li>{{ $user->name }} <span class="number">{{ $user->products_count }}</span></li>
                @endforeach
            </ul>
        </section>
        <section class="panel">
            <h2>Low stock</h2>
            <ul class="rows">
                @forelse ($lowStockProducts as $product)
                    <li>
                        <div>
                            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                            <span class="sub">{{ $product->categories->pluck('name')->join(', ') }}</span>
                        </div>
                        <span class="number low">{{ $product->stock }}</span>
                    </li>
                @empty
                    <li class="muted">Every product has more than {{ \App\Models\Product::LOW_STOCK_THRESHOLD }} in stock.</li>
                @endforelse
            </ul>
        </section>
        </div>
    </div>
</x-layout>
