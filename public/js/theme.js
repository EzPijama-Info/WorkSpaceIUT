const boutonTheme = document.getElementById('theme-sombre');
function appliquerTheme(sombre) {
    document.documentElement.dataset.bsTheme = sombre ? 'dark' : 'light';
    boutonTheme.setAttribute('aria-pressed', String(sombre));
}
appliquerTheme(localStorage.getItem('theme-coworking') === 'dark');
boutonTheme.addEventListener('click', () => {
    const sombre = document.documentElement.dataset.bsTheme !== 'dark';
    appliquerTheme(sombre);
    localStorage.setItem('theme-coworking', sombre ? 'dark' : 'light');
});
