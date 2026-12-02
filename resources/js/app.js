const toggle = document.querySelector('[data-nav-toggle]');
const navigation = document.getElementById('primary-navigation');

const dropdown = document.querySelector('[data-nav-dropdown]');

if (dropdown) {
    document.addEventListener('click', (event) => {
        if (!dropdown.contains(event.target)) dropdown.open = false;
    });
}

const drawer = document.getElementById('navigation-drawer');
if (toggle && navigation && drawer?.showModal) {
    const mobile = window.matchMedia('(max-width: 960px)');
    const originalPosition = document.createComment('Primary navigation');
    navigation.before(originalPosition);
    document.documentElement.setAttribute('data-menu-enhanced', '');

    const syncMenu = () => {
        if (mobile.matches) {
            drawer.append(navigation);
        } else {
            if (drawer.open) drawer.close();
            originalPosition.after(navigation);
        }
    };

    toggle.addEventListener('click', () => {
        drawer.showModal();
        toggle.setAttribute('aria-expanded', 'true');
    });
    drawer.querySelector('.nav-drawer-close').addEventListener('click', () => drawer.close());
    drawer.addEventListener('click', (event) => {
        if (event.target === drawer || event.target.closest('a[href]')) drawer.close();
    });
    drawer.addEventListener('close', () => {
        toggle.setAttribute('aria-expanded', 'false');
        if (dropdown) dropdown.open = false;
        if (mobile.matches) toggle.focus({ preventScroll: true });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        if (drawer.open) {
            event.preventDefault();
            drawer.close();
        } else if (dropdown?.open) {
            dropdown.open = false;
            dropdown.querySelector('summary').focus();
        }
    });

    mobile.addEventListener('change', syncMenu);
    window.addEventListener('pagehide', () => {
        if (drawer.open) drawer.close();
    });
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

const header = document.querySelector('[data-site-header]');
const backToTop = document.querySelector('[data-back-to-top]');
const syncScroll = () => {
    header?.classList.toggle('is-at-top', window.scrollY <= 24);
    if (backToTop && document.activeElement !== backToTop) backToTop.hidden = window.scrollY < 520;
};

window.addEventListener('scroll', syncScroll, { passive: true });
window.addEventListener('pageshow', syncScroll);
syncScroll();
backToTop?.addEventListener('click', (event) => {
    event.preventDefault();
    header?.querySelector('.brand')?.focus({ preventScroll: true });
    window.scrollTo({ top: 0, behavior: motion.matches ? 'smooth' : 'instant' });
});
backToTop?.addEventListener('blur', syncScroll);

const hero = document.querySelector('[data-hero-slider]');
if (hero) {
    const slides = [...hero.querySelectorAll('[data-hero-slide]')];
    const controls = hero.querySelector('[data-hero-controls]');
    const pills = hero.querySelector('[data-hero-pills]');
    const picks = [...pills.querySelectorAll('[data-hero-pick]')];
    const status = hero.querySelector('[data-hero-status]');
    let index = 0;
    let lastChange = Date.now();

    const prepareNextSlide = () => {
        if (motion.matches) slides[(index + 1) % slides.length].querySelector('img').loading = 'eager';
    };

    if (document.readyState === 'complete') {
        prepareNextSlide();
    } else {
        window.addEventListener('load', prepareNextSlide, { once: true });
    }

    const show = (step, announce = true) => {
        slides[index].hidden = true;
        picks[index].removeAttribute('aria-current');
        index = (index + step + slides.length) % slides.length;
        slides[index].hidden = false;
        picks[index].setAttribute('aria-current', 'true');
        slides[index].querySelector('img').loading = 'eager';
        prepareNextSlide();
        lastChange = Date.now();
        if (announce) status.textContent = `Slide ${index + 1} of ${slides.length}. ${slides[index].querySelector('.hero-heading').textContent.trim()}`;
    };

    for (const button of controls.querySelectorAll('[data-hero-step]')) {
        button.addEventListener('click', () => show(Number(button.dataset.heroStep)));
    }
    for (const [position, button] of picks.entries()) {
        button.addEventListener('click', () => show(position - index));
    }

    const onArrow = (event) => {
        if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        show(event.key === 'ArrowLeft' ? -1 : 1);
        if (pills.contains(event.target)) picks[index].focus();
    };
    controls.addEventListener('keydown', onArrow);
    pills.addEventListener('keydown', onArrow);
    controls.hidden = false;
    pills.hidden = false;

    window.setInterval(() => {
        if (!motion.matches || document.hidden || hero.querySelector(':focus-visible, .hero-copy:hover')) return;
        const bounds = hero.getBoundingClientRect();
        if (bounds.bottom > 140 && bounds.top < innerHeight && Date.now() - lastChange >= 6500) show(1, false);
    }, 500);
}

for (const slider of document.querySelectorAll('[data-track-slider]')) {
    const track = slider.querySelector('[data-slide-track]');
    const controls = slider.querySelector('[data-track-controls]');
    const [previous, next] = controls.querySelectorAll('button');
    const end = () => track.scrollWidth - track.clientWidth;
    const sync = () => {
        controls.hidden = end() <= 1;
        previous.disabled = track.scrollLeft <= 1;
        next.disabled = track.scrollLeft >= end() - 1;
    };
    const advance = (direction) => track.scrollBy({
        left: direction * (track.firstElementChild.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap)),
        behavior: motion.matches ? 'smooth' : 'instant',
    });
    for (const button of [previous, next]) {
        button.addEventListener('click', () => advance(Number(button.dataset.trackStep)));
    }
    track.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', sync);
    sync();

    if (slider.hasAttribute('data-track-auto') && 'IntersectionObserver' in window) {
        let visible = false;
        const observer = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; }, { threshold: .5 });
        observer.observe(track);
        window.setInterval(() => {
            if (!visible || document.hidden || !motion.matches || end() <= 1 || slider.matches(':hover, :focus-within')) return;
            if (next.disabled) track.scrollTo({ left: 0, behavior: 'smooth' });
            else advance(1);
        }, 4300);
    }
}

const gallery = document.querySelector('[data-gallery-grid]');
const grid = gallery?.querySelector('[data-gallery-group]');
const loadMore = gallery?.querySelector('[data-gallery-more]');
if (grid && loadMore) {
    const photos = [...grid.querySelectorAll('[data-gallery-image]')];
    let rows = 3;
    const columns = () => getComputedStyle(grid).gridTemplateColumns.split(' ').length;
    const render = () => {
        const visible = rows * columns();
        photos.forEach((photo, index) => { photo.hidden = index >= visible; });
        loadMore.hidden = visible >= photos.length;
    };
    const revealAlbum = () => {
        const target = photos.find((photo) => photo.id && location.hash === '#' + photo.id);
        if (target) rows = Math.max(rows, Math.ceil((photos.indexOf(target) + 1) / columns()));
        render();
        target?.scrollIntoView();
    };
    loadMore.addEventListener('click', () => {
        const firstNewPhoto = photos[rows * columns()];
        rows += 1;
        render();
        firstNewPhoto?.focus({ preventScroll: true });
    });
    window.matchMedia('(max-width: 620px)').addEventListener('change', render);
    window.addEventListener('hashchange', revealAlbum);
    revealAlbum();
}

const lightbox = document.querySelector('[data-gallery-lightbox]');
if (lightbox && typeof lightbox.showModal === 'function') {
    const image = lightbox.querySelector('[data-lightbox-photo]');
    const caption = lightbox.querySelector('[data-lightbox-caption]');
    const steps = [...lightbox.querySelectorAll('[data-lightbox-step]')];
    let photos = [];
    let index = 0;
    let opener;

    const show = (step) => {
        index = (index + step + photos.length) % photos.length;
        const photo = photos[index];
        const altText = photo.querySelector('img').alt;
        image.src = photo.href;
        image.alt = altText;
        caption.textContent = `${index + 1} / ${photos.length}${altText ? ' · ' + altText : ''}`;
    };

    document.addEventListener('click', (event) => {
        const link = event.target.closest('[data-gallery-image]');
        if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        const group = link.closest('[data-gallery-group]');
        photos = [...group.querySelectorAll('[data-gallery-image]:not([hidden]):not([data-marquee-clone])')];
        index = link.hasAttribute('data-marquee-clone') ? Number(link.dataset.marqueeClone) : photos.indexOf(link);
        opener = link;
        steps.forEach(button => { button.hidden = photos.length < 2; });
        show(0);
        lightbox.showModal();
    });
    for (const button of steps) button.addEventListener('click', () => show(Number(button.dataset.lightboxStep)));
    lightbox.querySelector('[data-lightbox-close]').addEventListener('click', () => lightbox.close());
    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) lightbox.close();
    });
    lightbox.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            lightbox.close();
            return;
        }
        if (!['ArrowLeft', 'ArrowRight'].includes(event.key) || photos.length < 2) return;
        event.preventDefault();
        show(event.key === 'ArrowLeft' ? -1 : 1);
    });
    lightbox.addEventListener('close', () => {
        const target = opener?.hasAttribute('data-marquee-clone') ? opener.closest('[data-gallery-group]') : opener;
        target?.focus({ preventScroll: true });
    });
}

const marquee = document.querySelector('[data-gallery-marquee]');
if (marquee) {
    const track = marquee.querySelector('[data-gallery-group]');
    const canHover = window.matchMedia('(hover: hover)');
    const originals = [...track.querySelectorAll('[data-gallery-image]')];
    const controls = marquee.querySelector('[data-marquee-controls]');
    let clones = [];
    let visible = false;
    let carry = 0;
    let previousFrame = 0;
    let manualUntil = 0;
    let frameId = 0;
    let loopLength = 0;
    const [previous, next] = controls.querySelectorAll('button');
    const updateButtons = () => {
        previous.disabled = !loopLength && track.scrollLeft <= 1;
        next.disabled = !loopLength && track.scrollLeft >= track.scrollWidth - track.clientWidth - 1;
    };
    const sync = () => {
        const needsLoop = motion.matches && originals.length > 1;
        if (needsLoop && !clones.length) {
            const repeats = originals.length < 3 ? 2 : 1;
            clones = Array.from({ length: repeats }, () => originals.map((photo, index) => {
                const clone = photo.cloneNode(true);
                clone.dataset.marqueeClone = index;
                clone.tabIndex = -1;
                clone.setAttribute('aria-hidden', 'true');
                track.append(clone);
                return clone;
            })).flat();
        } else if (!needsLoop && clones.length) {
            const position = track.scrollLeft % loopLength;
            clones.forEach(clone => clone.remove());
            clones = [];
            track.scrollLeft = position;
        }
        loopLength = clones.length ? clones[0].offsetLeft - originals[0].offsetLeft : 0;
        track.classList.toggle('is-marquee', needsLoop);
        updateButtons();
        controls.hidden = track.scrollWidth - track.clientWidth <= 1;
    };

    const step = () => originals[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap);
    for (const button of controls.querySelectorAll('[data-marquee-step]')) {
        button.addEventListener('click', () => {
            const direction = Number(button.dataset.marqueeStep);
            const length = loopLength;
            manualUntil = performance.now() + 850;
            if (length && direction < 0 && track.scrollLeft < step()) track.scrollLeft += length;
            track.scrollBy({ left: direction * step(), behavior: motion.matches ? 'smooth' : 'instant' });
        });
    }

    const queueFrame = () => {
        if (!frameId && visible && motion.matches) frameId = requestAnimationFrame(frame);
    };

    const frame = (now) => {
        frameId = 0;
        const elapsed = Math.min(now - previousFrame, 50);
        previousFrame = now;
        const length = loopLength;
        if (length && now >= manualUntil) {
            if (track.scrollLeft >= length && !lightbox?.open) track.scrollLeft -= length;
            const interacting = (canHover.matches && marquee.matches(':hover')) || marquee.querySelector(':focus-visible');
            if (!document.hidden && !lightbox?.open && !interacting) {
                carry += elapsed * .027;
                const pixels = Math.floor(carry);
                if (pixels) {
                    track.scrollLeft += pixels;
                    carry -= pixels;
                }
            }
        }
        queueFrame();
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            queueFrame();
        });
        observer.observe(marquee);
    }
    track.addEventListener('scroll', updateButtons, { passive: true });
    motion.addEventListener('change', () => {
        sync();
        queueFrame();
    });
    window.addEventListener('resize', sync);
    sync();
}
