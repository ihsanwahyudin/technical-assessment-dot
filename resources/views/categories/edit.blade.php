<x-layout title="Edit category">
    <a class="back" href="{{ route('categories.index') }}">Back to categories</a>
    <h1>Edit {{ $category->name }}</h1>
    <form class="panel form" method="POST" action="{{ route('categories.update', $category) }}" autocomplete="off">
        @method('PUT')
        @include('categories._form')
        <div class="actions">
            <button class="button button-primary" type="submit">Save changes</button>
            <a class="button button-quiet" href="{{ route('categories.index') }}">Cancel</a>
        </div>
    </form>
</x-layout>
