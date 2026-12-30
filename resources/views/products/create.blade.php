<x-layout title="Add product">
    <a class="back" href="{{ route('products.index') }}">Back to products</a>
    <h1>Add product</h1>
    <form class="panel form" method="POST" action="{{ route('products.store') }}" autocomplete="off">
        @include('products._form')
        <div class="actions">
            <button class="button button-primary" type="submit">Add product</button>
            <a class="button button-quiet" href="{{ route('products.index') }}">Cancel</a>
        </div>
    </form>
</x-layout>
