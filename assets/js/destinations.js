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

// Interactive map: when Leaflet has loaded, swap the drawn island map for an OpenStreetMap map
// with the same pins. Pins come from the links in the drawn map, so both always match.
(function () {
    const holder = document.querySelector('[data-live-map]');
    if (!holder || typeof window.L === 'undefined') {
        return;
    }

    const pins = Array.from(holder.querySelectorAll('.map-pin[data-lat][data-lng]'));
    if (pins.length === 0) {
        return;
    }

    const canvas = document.createElement('div');
    canvas.className = 'live-map';
    holder.append(canvas);
    holder.classList.add('is-live');

    const map = L.map(canvas, {
        scrollWheelZoom: false,                       // don't trap page scrolling
        maxBounds: [[5.3, 78.9], [10.4, 82.7]],       // stay around Sri Lanka
        minZoom: 6,
    });

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);

    const points = pins.map((pin) => {
        const point = [parseFloat(pin.dataset.lat), parseFloat(pin.dataset.lng)];
        const dimmed = pin.classList.contains('is-dimmed');

        const marker = L.marker(point, {
            title: pin.dataset.name,
            alt: pin.dataset.name,
            riseOnHover: true,
            icon: L.divIcon({ className: 'live-pin' + (dimmed ? ' is-dimmed' : ''), iconSize: [18, 18] }),
        }).addTo(map);

        // Popup built from DOM nodes, so names are never treated as HTML.
        const popup = document.createElement('div');
        popup.className = 'live-popup';
        const name = document.createElement('strong');
        name.textContent = pin.dataset.name;
        const province = document.createElement('span');
        province.textContent = pin.dataset.province;
        const link = document.createElement('a');
        link.href = pin.getAttribute('href');
        link.textContent = 'View destination →';
        popup.append(name, province, link);

        marker.bindPopup(popup);
        marker.bindTooltip(pin.dataset.name, { direction: 'top', offset: [0, -10] });
        return point;
    });

    map.fitBounds(points, { padding: [28, 28], maxZoom: 9 });
})();
