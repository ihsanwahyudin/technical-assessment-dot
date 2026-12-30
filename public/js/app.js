// Ask for confirmation before a form marked with data-confirm is submitted.
// Without JavaScript the form still works; it just submits straight away.
const dialog = document.getElementById('delete-dialog');

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        dialog.querySelector('[data-delete-name]').textContent = form.dataset.confirm;
        dialog.returnValue = '';
        dialog.onclose = () => {
            // form.submit() does not fire the submit event again.
            if (dialog.returnValue === 'confirm') form.submit();
        };
        dialog.showModal();
    });
});

// Explain why a record cannot be deleted instead of sending the request.
const inUseDialog = document.getElementById('in-use-dialog');

document.querySelectorAll('form[data-in-use]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        inUseDialog.querySelector('[data-in-use-message]').textContent = form.dataset.inUse;
        inUseDialog.querySelector('[data-in-use-link]').href = form.dataset.link;
        inUseDialog.showModal();
    });
});
