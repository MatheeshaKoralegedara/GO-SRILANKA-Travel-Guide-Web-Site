// Booking wizard: show one step at a time, check each step before moving on, and keep the
// trip summary up to date. Without JavaScript the form shows all steps and still works;
// the server checks everything again (process_booking.php).
(function () {
    const form = document.getElementById('bookingForm');
    if (!form) {
        return;
    }

    const page = form.closest('.booking-page');
    const steps = Array.from(form.querySelectorAll('.wizard-step'));
    const progress = Array.from(document.querySelectorAll('[data-progress-step]'));
    const backButton = form.querySelector('[data-wizard-back]');
    const nextButton = form.querySelector('[data-wizard-next]');
    const submitButton = form.querySelector('[data-wizard-submit]');
    let current = Number(form.dataset.startStep) || 1;

    // ---------- Steps ----------
    function showStep(number, moveFocus) {
        current = number;
        steps.forEach((step) => step.classList.toggle('is-current', Number(step.dataset.step) === number));
        progress.forEach((item) => {
            const n = Number(item.dataset.progressStep);
            item.classList.toggle('is-done', n < number);
            if (n === number) {
                item.setAttribute('aria-current', 'step');
            } else {
                item.removeAttribute('aria-current');
            }
        });
        backButton.hidden = number === 1;
        nextButton.hidden = number === steps.length;
        submitButton.hidden = number !== steps.length;

        if (moveFocus) {
            const heading = steps[number - 1].querySelector('legend h2');
            heading.setAttribute('tabindex', '-1');
            heading.focus();
            page.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Check the fields of the current step with the browser's own validation messages.
    function stepIsValid(number) {
        const fields = steps[number - 1].querySelectorAll('input, select, textarea');
        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                return false;
            }
        }
        return true;
    }

    nextButton.addEventListener('click', () => {
        if (stepIsValid(current)) {
            showStep(current + 1, true);
        }
    });

    backButton.addEventListener('click', () => showStep(current - 1, true));

    // Enter in a text field moves to the next step instead of sending the form early.
    form.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && event.target.tagName === 'INPUT' && current < steps.length) {
            event.preventDefault();
            nextButton.click();
        }
    });

    form.classList.add('is-enhanced');
    page.classList.add('has-wizard');
    showStep(current, false);

    // ---------- + / − counters ----------
    form.querySelectorAll('[data-counter-step]').forEach((button) => {
        button.hidden = false;
        button.addEventListener('click', () => {
            const input = button.parentElement.querySelector('input');
            const value = (parseInt(input.value, 10) || 0) + Number(button.dataset.counterStep);
            input.value = Math.min(Number(input.max), Math.max(Number(input.min), value));
            input.dispatchEvent(new Event('input', { bubbles: true }));
        });
    });

    // ---------- Live summary ----------
    const summary = (key) => document.querySelector(`[data-summary="${key}"]`);
    const summaryImage = document.querySelector('[data-summary-image]');
    const value = (name) => form.elements[name]?.value || '';

    function plural(n, one, many) {
        return n + ' ' + (n === 1 ? one : many);
    }

    function updateSummary() {
        const destination = form.querySelector('input[name="destination"]:checked');
        summary('destination').textContent = destination
            ? (destination.value === 'custom' ? 'Custom tour' : destination.value)
            : '—';
        if (destination && destination.dataset.image) {
            summaryImage.src = destination.dataset.image;
            summaryImage.hidden = false;
        } else {
            summaryImage.hidden = true;
        }

        summary('travelDate').textContent = value('travelDate') || '—';
        summary('duration').textContent = value('duration') ? plural(Number(value('duration')), 'day', 'days') : '—';
        const children = Number(value('children')) || 0;   // "2 adults, 1 child" / "2 adults" (same as the booking page)
        summary('travellers').textContent =
            plural(Number(value('adults')) || 0, 'adult', 'adults') + (children > 0 ? ', ' + plural(children, 'child', 'children') : '');

        const stay = form.querySelector('input[name="accommodation"]:checked');
        summary('accommodation').textContent = stay ? stay.parentElement.querySelector('strong').textContent : '—';

        const extras = Array.from(form.querySelectorAll('input[name="extras[]"]:checked'))
            .map((box) => box.parentElement.textContent.trim());
        summary('extras').textContent = extras.length ? extras.join(', ') : 'None';
    }

    form.addEventListener('input', updateSummary);
    form.addEventListener('change', updateSummary);
    updateSummary();
})();
