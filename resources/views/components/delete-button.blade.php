@props(['action', 'name'])
<form method="POST" action="{{ $action }}" data-confirm="{{ $name }}">
    @csrf
    @method('DELETE')
    <button {{ $attributes->class('button button-danger') }} type="submit">Delete<span class="sr-only"> {{ $name }}</span></button>
</form>
