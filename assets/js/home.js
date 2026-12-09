// Home page: "Where to go in <month>" — month and interest filters for the destination cards.
(function () {
    const grid = document.querySelector('[data-season-grid]');
    if (!grid) {
        return;
    }

    const cards = Array.from(grid.querySelectorAll('.dest-card'));
    const monthButtons = document.querySelectorAll('[data-month]');
    const interestButtons = document.querySelectorAll('[data-interest]');
    const monthName = document.querySelector('[data-month-name]');
    const emptyMessage = document.querySelector('[data-season-empty]');
    const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July',
        'August', 'September', 'October', 'November', 'December'];

    const pressed = (buttons) => Array.from(buttons).find((b) => b.getAttribute('aria-pressed') === 'true');
    let month = Number(pressed(monthButtons)?.dataset.month || new Date().getMonth() + 1);
    let interest = '';

    function render() {
        monthName.textContent = MONTHS[month - 1];
        let visible = 0;

        cards.forEach((card) => {
            const months = card.dataset.months.split(',').map(Number);
            const tags = card.dataset.tags.split('|');
            const ideal = months.includes(month);
            const badge = card.querySelector('.dest-card__badge');

            card.hidden = interest !== '' && !tags.includes(interest);
            card.dataset.ideal = ideal ? '1' : '0';
            card.classList.toggle('is-off-season', !ideal);
            badge.textContent = ideal ? 'Ideal in ' + MONTHS[month - 1].slice(0, 3) : 'Off-season';
            badge.classList.toggle('badge--dark', !ideal);
            visible += card.hidden ? 0 : 1;
        });

        // Ideal destinations first; otherwise keep the original order (sort is stable).
        cards
            .slice()
            .sort((a, b) => Number(b.dataset.ideal) - Number(a.dataset.ideal))
            .forEach((card) => grid.appendChild(card));

        emptyMessage.hidden = visible > 0;
    }

    function select(buttons, button) {
        buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
    }

    monthButtons.forEach((button) => button.addEventListener('click', () => {
        month = Number(button.dataset.month);
        select(monthButtons, button);
        render();
    }));

    interestButtons.forEach((button) => button.addEventListener('click', () => {
        interest = button.dataset.interest;
        select(interestButtons, button);
        render();
    }));
})();
