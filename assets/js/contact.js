// Contact form: quick checks in the browser before sending.
// The server checks everything again (process_contact.php).
(function () {
    const form = document.getElementById('contactForm');
    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        const value = (id) => document.getElementById(id).value.trim();
        const errors = [];

        if (value('contactFullName').length < 2) {
            errors.push('Full Name is required.');
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value('contactEmail'))) {
            errors.push('Please enter a valid email address.');
        }
        if (value('contactSubject') === '') {
            errors.push('Subject is required.');
        }
        if (value('contactMessage') === '') {
            errors.push('Message field cannot be empty.');
        }

        if (errors.length > 0) {
            event.preventDefault();
            alert('Please correct the following:\n\n' + errors.join('\n'));
        }
    });
})();
