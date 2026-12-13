/* =====================================================================
   AUTOCARE – JavaScript used on every page
   1. Light / dark theme switch (the choice is remembered in the browser)
   2. "Are you sure?" questions for forms marked with data-confirm
   ===================================================================== */

'use strict';

const THEME_STORAGE_KEY = 'autocare-theme';

/**
 * Shows the page in the light or dark theme and updates the switch button.
 */
function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);

    const button = document.getElementById('themeToggle');
    if (!button) {
        return;
    }

    const isDark = theme === 'dark';
    button.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
    button.innerHTML = isDark
        ? '<span class="theme-icon" aria-hidden="true">☀</span> <span class="theme-label">Light mode</span>'
        : '<span class="theme-icon" aria-hidden="true">☾</span> <span class="theme-label">Dark mode</span>';
}

/**
 * Reads the saved theme. Some browsers block localStorage, so errors are ignored.
 */
function getSavedTheme() {
    try {
        const theme = localStorage.getItem(THEME_STORAGE_KEY);
        return theme === 'dark' ? 'dark' : 'light';
    } catch (error) {
        return 'light';
    }
}

function saveTheme(theme) {
    try {
        localStorage.setItem(THEME_STORAGE_KEY, theme);
    } catch (error) {
        // The theme still changes; it just is not remembered.
    }
}

function setUpThemeToggle() {
    applyTheme(getSavedTheme());

    const button = document.getElementById('themeToggle');
    if (!button) {
        return;
    }

    button.addEventListener('click', () => {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        saveTheme(newTheme);
        applyTheme(newTheme);
    });
}

/**
 * Asks for confirmation before sending a form, e.g.
 * <form method="post" data-confirm="Delete this vehicle?">
 */
function setUpConfirmDialogs() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const question = form.getAttribute('data-confirm') || 'Are you sure?';

            if (!window.confirm(question)) {
                event.preventDefault();
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    setUpThemeToggle();
    setUpConfirmDialogs();
});
