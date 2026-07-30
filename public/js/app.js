/* =====================================================
   SQL Playground — app.js
   Global: dark mode toggle (all pages)
   Page-specific JS lives in each view's scripts section.
   ===================================================== */

function updateThemeIcon(theme) {
    const icon = document.getElementById('darkModeIcon');
    if (!icon) return;
    icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
}

// Apply correct icon immediately (theme already set by inline <head> script)
(function () {
    const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
    updateThemeIcon(current);
})();

document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('darkModeToggle');
    if (!btn) return;

    btn.addEventListener('click', function () {
        const current  = document.documentElement.getAttribute('data-bs-theme');
        const newTheme = current === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon(newTheme);
    });
});
