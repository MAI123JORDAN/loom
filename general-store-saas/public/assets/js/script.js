'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('toast') || createToast();
    let toastTimer;

    function showToast(message) {
        if (!toast || !message) return;
        toast.textContent = message;
        toast.classList.add('is-visible');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 3200);
    }

    function createToast() {
        const element = document.createElement('div');
        element.className = 'toast';
        element.id = 'toast';
        element.setAttribute('role', 'status');
        element.setAttribute('aria-live', 'polite');
        document.body.appendChild(element);
        return element;
    }

    document.querySelectorAll('[data-toast]').forEach((element) => {
        element.addEventListener('click', (event) => {
            event.preventDefault();
            showToast(element.dataset.toast);
        });
    });

    // Public mobile navigation.
    const mobileToggle = document.querySelector('[data-mobile-nav-toggle]');
    const mobileNav = document.querySelector('[data-mobile-nav]');
    if (mobileToggle && mobileNav) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = mobileNav.classList.toggle('is-open');
            mobileToggle.setAttribute('aria-expanded', String(isOpen));
        });
        mobileNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileNav.classList.remove('is-open');
                mobileToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Mobile dashboard sidebar.
    const sidebar = document.getElementById('app-sidebar');
    const scrim = document.querySelector('.sidebar-scrim');
    const openSidebar = () => {
        sidebar?.classList.add('is-open');
        scrim?.classList.add('is-visible');
    };
    const closeSidebar = () => {
        sidebar?.classList.remove('is-open');
        scrim?.classList.remove('is-visible');
    };
    document.querySelector('[data-sidebar-open]')?.addEventListener('click', openSidebar);
    document.querySelectorAll('[data-sidebar-close]').forEach((element) => element.addEventListener('click', closeSidebar));

    // Password visibility buttons.
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Hide' : 'Show';
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });

    // These forms intentionally have no backend action yet.
    document.querySelectorAll('[data-demo-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const feedback = form.querySelector('[data-form-feedback]');
            const message = 'Frontend only: connect this form to your PHP controller and database.';
            if (feedback) feedback.textContent = message;
            showToast('Form UI is ready. Backend processing is yours to implement.');
        });
    });

    // Dismiss the dashboard information banner.
    document.querySelector('[data-dismiss-notice]')?.addEventListener('click', (event) => {
        event.currentTarget.closest('.dashboard-notice')?.remove();
    });

    // Demo navigation links do not pretend to load missing pages.
    document.querySelectorAll('[data-demo-link]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            showToast('This screen is a planned module. Build it as your next frontend/backend step.');
        });
    });

    // Simple sample chart period switcher. Replace with real report data later.
    const periodSelect = document.querySelector('[data-period-select]');
    const chartTotal = document.getElementById('chart-total');
    const chartColumns = document.getElementById('chart-columns');
    const chartSamples = {
        week: { total: '₣ 284,500', values: [38, 61, 49, 77, 65, 92, 72], labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] },
        month: { total: '₣ 1,245,000', values: [48, 59, 42, 72, 62, 88, 76], labels: ['1–4', '5–8', '9–12', '13–16', '17–20', '21–24', '25–28'] },
        year: { total: '₣ 12,860,000', values: [42, 53, 64, 58, 76, 82, 94], labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'] }
    };
    periodSelect?.addEventListener('change', () => {
        const sample = chartSamples[periodSelect.value];
        if (!sample || !chartTotal || !chartColumns) return;
        chartTotal.textContent = sample.total;
        chartColumns.innerHTML = sample.values.map((value, index) => {
            const todayClass = index === sample.values.length - 1 ? ' class="today-bar"' : '';
            return `<div class="chart-column"><i${todayClass} style="height:${value}%"></i><span>${sample.labels[index]}</span></div>`;
        }).join('');
    });
});
