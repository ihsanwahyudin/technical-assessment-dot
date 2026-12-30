<x-layout title="Add category">
    <a class="back" href="{{ route('categories.index') }}">Back to categories</a>
    <h1>Add category</h1>
    <form class="panel form" method="POST" action="{{ route('categories.store') }}" autocomplete="off">
        @include('categories._form')
        <div class="actions">
            <button class="button button-primary" type="submit">Add category</button>
            <a class="button button-quiet" href="{{ route('categories.index') }}">Cancel</a>
        </div>
    </form>
</x-layout>
