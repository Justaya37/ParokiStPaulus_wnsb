(function () {
    'use strict';

    var STORAGE_KEY = 'paroki_theme';
    var rootEl = document.documentElement;

    function getSavedTheme() {
        try {
            var stored = window.localStorage.getItem(STORAGE_KEY);
            return stored === 'dark' ? 'dark' : 'light';
        } catch (e) {
            return 'light';
        }
    }

    function saveTheme(theme) {
        try {
            window.localStorage.setItem(STORAGE_KEY, theme);
        } catch (e) {
            // Ignore storage restrictions
        }
    }

    function applyTheme(theme) {
        if (theme === 'dark') {
            rootEl.setAttribute('data-theme', 'dark');
        } else {
            rootEl.removeAttribute('data-theme');
        }
        updateToggleButtons(theme);
    }

    function updateToggleButtons(theme) {
        var isDark = theme === 'dark';
        var buttons = document.querySelectorAll('[data-theme-toggle]');

        buttons.forEach(function (btn) {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('aria-label', isDark ? 'Beralih ke Light Mode' : 'Beralih ke Dark Mode');
            btn.setAttribute('title', isDark ? 'Mode Terang (Light)' : 'Mode Gelap (Dark)');

            var iconEl = btn.querySelector('[data-theme-icon]');
            var labelEl = btn.querySelector('[data-theme-label]');

            if (iconEl) {
                iconEl.classList.remove('fa-sun', 'fa-moon', 'theme-icon-sun', 'theme-icon-moon');
                if (isDark) {
                    iconEl.classList.add('fa-sun', 'theme-icon-sun');
                } else {
                    iconEl.classList.add('fa-moon', 'theme-icon-moon');
                }
            }

            if (labelEl) {
                labelEl.textContent = isDark ? 'Light' : 'Dark';
            }
        });
    }

    // Apply immediately before first paint to prevent theme flash
    var initialTheme = getSavedTheme();
    applyTheme(initialTheme);

    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(getSavedTheme());

        var buttons = document.querySelectorAll('[data-theme-toggle]');
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var current = rootEl.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                var next = current === 'dark' ? 'light' : 'dark';
                saveTheme(next);
                applyTheme(next);
            });
        });
    });
})();
