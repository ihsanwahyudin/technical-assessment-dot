<x-layout title="Edit product">
    <a class="back" href="{{ route('products.show', $product) }}">Back to product details</a>
    <h1>Edit {{ $product->name }}</h1>
    <form class="panel form" method="POST" action="{{ route('products.update', $product) }}" autocomplete="off">
        @method('PUT')
        @include('products._form')
        <div class="actions">
            <button class="button button-primary" type="submit">Save changes</button>
            <a class="button button-quiet" href="{{ route('products.show', $product) }}">Cancel</a>
        </div>
    </form>
</x-layout>
