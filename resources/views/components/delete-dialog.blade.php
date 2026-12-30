@props(['item'])
<dialog id="delete-dialog" aria-labelledby="delete-title">
    <h2 id="delete-title">Delete this {{ $item }}?</h2>
    <p><strong data-delete-name></strong> will be permanently deleted. This cannot be undone.</p>
    <form method="dialog" class="actions">
        <button class="button" value="cancel" autofocus>Cancel</button>
        <button class="button button-danger-solid" value="confirm">Delete {{ $item }}</button>
    </form>
</dialog>
