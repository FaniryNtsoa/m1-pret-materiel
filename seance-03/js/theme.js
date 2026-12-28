const page = document.documentElement;             // la balise <html>
const interrupteur = document.getElementById('theme');

function appliquer(theme) {
  page.setAttribute('data-bs-theme', theme);
  interrupteur.checked = theme === 'dark';         // coché = sombre
  localStorage.setItem('theme', theme);            // mémorise le choix
}

appliquer(localStorage.getItem('theme') || 'light');

interrupteur.addEventListener('change', () => {
  appliquer(interrupteur.checked ? 'dark' : 'light');
});