@props(['item', 'linkText'])
<dialog id="in-use-dialog" aria-labelledby="in-use-title">
    <h2 id="in-use-title">This {{ $item }} cannot be deleted</h2>
    <p data-in-use-message></p>
    <form method="dialog" class="actions">
        <button class="button" autofocus>Close</button>
        <a class="button button-primary" data-in-use-link>{{ $linkText }}</a>
    </form>
</dialog>
