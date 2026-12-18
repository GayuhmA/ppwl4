import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const navToggle = document.querySelector('.nav-toggle');
const siteNavigation = document.getElementById('site-navigation');
const mobileNavigation = window.matchMedia('(max-width: 991.98px)');

if (navToggle && siteNavigation) {
    document.documentElement.classList.add('js-enabled');

    const closeNavigation = (returnFocus = false) => {
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Buka navigasi');
        siteNavigation.classList.remove('is-open');

        if (returnFocus) navToggle.focus();
    };

    const syncNavigation = () => {
        if (!mobileNavigation.matches) {
            navToggle.setAttribute('aria-expanded', 'false');
            navToggle.setAttribute('aria-label', 'Buka navigasi');
            siteNavigation.classList.remove('is-open');
            return;
        }

        siteNavigation.classList.toggle('is-open', navToggle.getAttribute('aria-expanded') === 'true');
    };

    navToggle.addEventListener('click', () => {
        const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
        navToggle.setAttribute('aria-expanded', String(!isExpanded));
        navToggle.setAttribute('aria-label', isExpanded ? 'Buka navigasi' : 'Tutup navigasi');
        siteNavigation.classList.toggle('is-open', !isExpanded);
    });

    siteNavigation.addEventListener('click', (event) => {
        if (mobileNavigation.matches && event.target.closest('a')) closeNavigation();
    });

    document.addEventListener('click', (event) => {
        if (mobileNavigation.matches && navToggle.getAttribute('aria-expanded') === 'true'
            && !siteNavigation.contains(event.target) && !navToggle.contains(event.target)) {
            closeNavigation();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
            closeNavigation(true);
        }
    });

    mobileNavigation.addEventListener('change', syncNavigation);
    syncNavigation();
}
