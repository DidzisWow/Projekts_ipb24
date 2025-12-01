document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('themeToggle');
    const body = document.body;

    const saved = localStorage.getItem('theme');
    if (saved === 'dark') {
        body.classList.add('dark');
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            body.classList.toggle('dark');
            localStorage.setItem('theme', body.classList.contains('dark') ? 'dark' : 'light');
        });
    }
});
