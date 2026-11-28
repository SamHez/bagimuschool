const toggle = document.querySelector('[data-nav-toggle]');
const navigation = document.getElementById('primary-navigation');

if (toggle && navigation) {
    const mobile = window.matchMedia('(max-width: 960px)');
    const setMenu = (open) => {
        navigation.hidden = mobile.matches && !open;
        toggle.setAttribute('aria-expanded', String(mobile.matches && open));
    };

    const syncMenu = () => {
        toggle.hidden = !mobile.matches;
        const focusWasOnToggle = document.activeElement === toggle;
        setMenu(mobile.matches && navigation.contains(document.activeElement));

        if (!mobile.matches && focusWasOnToggle) {
            navigation.querySelector('a')?.focus();
        }
    };

    toggle.addEventListener('click', () => setMenu(navigation.hidden));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setMenu(false);
            toggle.focus();
        }
    });

    mobile.addEventListener('change', syncMenu);
    syncMenu();
}

const motion = window.matchMedia('(prefers-reduced-motion: no-preference)');
if (motion.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.add('reveal-in');
                observer.unobserve(entry.target);
            }
        }
    }, { threshold: 0.16 });

    document.querySelectorAll('[data-reveal]').forEach((element) => observer.observe(element));
}

document.querySelector('[data-form-errors]')?.focus();
