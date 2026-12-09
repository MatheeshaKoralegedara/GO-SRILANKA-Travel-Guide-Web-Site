// Destinations list: apply filters as soon as they change (the form still works without JavaScript).
(function () {
    const form = document.querySelector('[data-auto-submit]');
    if (!form) {
        return;
    }

    const submitButton = form.querySelector('[data-submit-button]');

    // Remove empty fields so the URL stays short, e.g. destination.php?interest=Beaches
    function submit() {
        form.querySelectorAll('input, select').forEach((field) => {
            const empty = field.value === '' && (field.type !== 'radio' || field.checked);
            field.disabled = empty;
        });
        form.submit();
    }

    // Pills and month apply at once; the search box applies on Enter or when leaving it.
    form.addEventListener('change', submit);

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        submit();
    });

    if (submitButton) {
        submitButton.hidden = true;
    }
})();
