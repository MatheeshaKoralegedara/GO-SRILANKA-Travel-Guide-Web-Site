// Booking form: quick checks in the browser before sending.
// The server checks everything again (process_booking.php), so this is only for faster feedback.
(function () {
    const form = document.getElementById('bookingForm');
    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        const value = (id) => document.getElementById(id).value.trim();
        const errors = [];

        if (value('fullName').length < 2) {
            errors.push('Full name is required.');
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value('email'))) {
            errors.push('Please enter a valid email address.');
        }
        // Phone is optional; when given it may look like +94 77 123 4567.
        if (value('phone') !== '' && !/^\+?[0-9 ()-]{7,20}$/.test(value('phone'))) {
            errors.push('Phone number may contain digits, spaces, dashes and a leading +.');
        }
        if (value('destination') === '') {
            errors.push('Please select a destination.');
        }
        if (!(parseInt(value('adults'), 10) >= 1)) {
            errors.push('At least one adult must be included.');
        }

        // Today's date in the visitor's time zone (toISOString() alone would use UTC).
        const now = new Date();
        const today = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().split('T')[0];
        if (value('travelDate') === '' || value('travelDate') < today) {
            errors.push('Please select a travel date from today onwards.');
        }
        if (!(parseInt(value('duration'), 10) >= 1)) {
            errors.push('Duration must be at least 1 day.');
        }

        if (errors.length > 0) {
            event.preventDefault();
            alert('Please fix the following errors:\n\n' + errors.join('\n'));
        }
    });
})();
