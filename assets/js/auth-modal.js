// Home page login / register popup.
(function () {
    const modal = document.getElementById('loginModal');
    if (!modal) {
        return;
    }

    const closeButton = modal.querySelector('.close-button');
    const tabButtons = modal.querySelectorAll('.tab-button');
    const tabContents = modal.querySelectorAll('.tab-content');
    let lastFocused = null;

    function showTab(tabId) {
        tabButtons.forEach((button) => {
            const active = button.dataset.tab === tabId;
            button.classList.toggle('active', active);
            button.setAttribute('aria-selected', String(active));
        });
        tabContents.forEach((content) => {
            content.classList.toggle('active', content.id === tabId + '-tab-content');
        });
    }

    function openModal(tabId) {
        lastFocused = document.activeElement;
        showTab(tabId || 'login');
        modal.classList.add('show-modal');
        const firstInput = modal.querySelector('.tab-content.active input:not([type="hidden"])');
        if (firstInput) {
            firstInput.focus();
        }
    }

    function closeModal() {
        modal.classList.remove('show-modal');
        if (lastFocused) {
            lastFocused.focus();
        }
    }

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => showTab(button.dataset.tab));
    });

    document.querySelectorAll('[data-show-tab]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            showTab(link.dataset.showTab);
        });
    });

    // Login / Book Now / Start Your Journey links for guests open the popup here instead of reloading.
    document.querySelectorAll('.js-open-login').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            openModal('login');
        });
    });

    closeButton.addEventListener('click', closeModal);
    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('show-modal')) {
            closeModal();
        }
    });

    // Open automatically after a redirect, e.g. start.php?login_required=true
    const params = new URLSearchParams(window.location.search);
    const openWith = {
        login_required: 'login',
        login_failed: 'login',
        registration_success: 'login',
        register_failed: 'register',
    };
    for (const [param, tab] of Object.entries(openWith)) {
        if (params.get(param) === 'true') {
            openModal(tab);
            history.replaceState(null, '', window.location.pathname);
            break;
        }
    }
})();
