@props(['action', 'name', 'reason', 'message', 'link'])
{{-- Without JavaScript the form is submitted and the server refuses with the same kind of message. --}}
<form method="POST" action="{{ $action }}" data-in-use="{{ $message }}" data-link="{{ $link }}">
    @csrf
    @method('DELETE')
    <button class="button button-in-use" type="submit" data-tooltip="{{ $reason }}">Delete<span class="sr-only"> {{ $name }}. {{ $reason }}</span></button>
</form>
