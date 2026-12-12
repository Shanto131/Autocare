'use strict';
document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    const themeButton = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('autocare-theme');
    const preferredTheme = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    const applyTheme = (theme) => {
        root.setAttribute('data-theme', theme);
        if (themeButton) {
            const dark = theme === 'dark';
            themeButton.setAttribute('aria-label', dark ? 'Switch to light theme' : 'Switch to dark theme');
            themeButton.innerHTML = `<span class="theme-icon" aria-hidden="true">${dark ? '☀' : '☾'}</span> <span class="theme-label">${dark ? 'Light mode' : 'Dark mode'}</span>`;
        }
    };
    applyTheme(savedTheme === 'dark' || savedTheme === 'light' ? savedTheme : 'light');
    if (themeButton) themeButton.addEventListener('click', () => {
        const nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        localStorage.setItem('autocare-theme', nextTheme);
        applyTheme(nextTheme);
    });
    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            const message = element.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(message)) event.preventDefault();
        });
    });
});
