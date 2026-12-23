const menuButton = document.querySelector('.menu-button');
const navigation = document.querySelector('#site-nav');
const groups = navigation.querySelectorAll('details');
const pageName = location.pathname.split('/').pop() || 'index.php';

for (const link of navigation.querySelectorAll('a')) {
    if (link.getAttribute('href').replace(/\.html$/, '.php') === pageName) link.setAttribute('aria-current', 'page');
}

function closeMenu() {
    groups.forEach(group => group.open = false);
    menuButton.setAttribute('aria-expanded', 'false');
}

menuButton.addEventListener('click', () => {
    if (menuButton.getAttribute('aria-expanded') === 'true') closeMenu();
    else menuButton.setAttribute('aria-expanded', 'true');
});
groups.forEach(group => group.addEventListener('toggle', () => {
    if (group.open) groups.forEach(other => {
        if (other !== group) other.open = false;
    });
}));
for (const eventName of ['click', 'focusin']) {
    document.addEventListener(eventName, event => {
        if (!navigation.contains(event.target) && !menuButton.contains(event.target)) closeMenu();
    });
}
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const active = navigation.querySelector('details[open]');
    if (active) {
        active.open = false;
        active.querySelector('summary').focus();
    } else if (menuButton.getAttribute('aria-expanded') === 'true') {
        closeMenu();
        menuButton.focus();
    }
});
matchMedia('(max-width:849px)').addEventListener('change', closeMenu);

// The homepage loads jQuery and Slick with deferred scripts.
document.addEventListener('DOMContentLoaded', () => {
    if (!document.querySelector('.as_banner_slider') || !window.jQuery?.fn.slick) return;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    jQuery('.as_banner_slider').slick({
        dots: true,
        arrows: false,
        infinite: true,
        speed: reducedMotion ? 0 : 500,
        autoplay: !reducedMotion,
        autoplaySpeed: 3000
    });
});

document.querySelector('#sign-finder').addEventListener('submit', event => {
    event.preventDefault();
    const date = document.querySelector('#birthday').valueAsDate;
    const signs = ['Capricorn','Aquarius','Pisces','Aries','Taurus','Gemini','Cancer',
        'Leo','Virgo','Libra','Scorpio','Sagittarius'];
    const starts = [20,19,21,20,21,21,23,23,23,23,22,22];
    const month = date.getUTCMonth();
    const index = month + (date.getUTCDate() >= starts[month] ? 1 : 0);
    event.target.querySelector('output').textContent = signs[index % 12] + ' (approx.)';
});