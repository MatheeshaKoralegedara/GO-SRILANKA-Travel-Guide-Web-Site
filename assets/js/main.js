// Shared site script (loaded on every page).

// Mobile menu: the burger button opens and closes the navigation.
(function () {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.getElementById('site-nav');
    if (!toggle || !nav) {
        return;
    }

    function setOpen(open) {
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    }

    toggle.addEventListener('click', () => setOpen(!nav.classList.contains('is-open')));

    // Close with Escape, or when the screen grows back to desktop width.
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && nav.classList.contains('is-open')) {
            setOpen(false);
            toggle.focus();
        }
    });
    window.matchMedia('(min-width: 901px)').addEventListener('change', (event) => {
        if (event.matches) {
            setOpen(false);
        }
    });
})();

// Heart buttons: save or remove a destination without reloading the page.
// Without JavaScript (or if the request fails) the form posts normally.
document.addEventListener('submit', async (event) => {
    const form = event.target.closest('[data-save-form]');
    if (!form) {
        return;
    }
    event.preventDefault();

    const button = form.querySelector('.save-btn');
    button.classList.add('is-busy');
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'application/json' },
        });
        if (!response.ok) {
            throw new Error('Request failed');
        }
        const { saved } = await response.json();
        // The same destination can appear twice on a page (e.g. hero and card).
        document.querySelectorAll('.save-btn[data-save-slug="' + CSS.escape(button.dataset.saveSlug) + '"]')
            .forEach((other) => other.setAttribute('aria-pressed', String(saved)));
    } catch (error) {
        HTMLFormElement.prototype.submit.call(form);
    } finally {
        button.classList.remove('is-busy');
    }
});

// Forms with data-confirm ask before submitting (e.g. "Cancel request").
document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-confirm]');
    if (form && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});
