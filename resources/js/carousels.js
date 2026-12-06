/* Home page hero carousel (ported from components/home/HeroCarousel.tsx). */

const INTERVAL = 6000;
const SLIDE_ACTIVE = ['opacity-100'];
const SLIDE_INACTIVE = ['pointer-events-none', 'opacity-0'];

function showSlide(slide, active) {
    slide.inert = !active;
    slide.classList.remove(...(active ? SLIDE_INACTIVE : SLIDE_ACTIVE));
    slide.classList.add(...(active ? SLIDE_ACTIVE : SLIDE_INACTIVE));
}

/**
 * Auto-rotating hero carousel (WAI-ARIA APG pattern). It advances every 6s for everyone; the first control
 * stops/starts it (WCAG 2.2.2) and keyboard focus inside pauses it. It deliberately does NOT pause on hover.
 */
export function initHeroCarousel() {
    const root = document.querySelector('[data-hero-carousel]');
    if (!root) return;
    const slides = Array.from(root.querySelectorAll('[data-slide]'));
    const live = root.querySelector('[data-live]');
    const playButton = root.querySelector('[data-play-toggle]');
    const dots = Array.from(root.querySelectorAll('[data-dot]'));
    let index = 0;
    let playing = true;
    let focusWithin = false;
    let timer = null;

    const rotating = () => playing && !focusWithin;
    const schedule = () => {
        window.clearTimeout(timer);
        if (rotating()) timer = window.setTimeout(() => go(index + 1), INTERVAL);
        live.setAttribute('aria-live', rotating() ? 'off' : 'polite');
    };
    const go = (i) => {
        index = (i + slides.length) % slides.length;
        slides.forEach((s, n) => showSlide(s, n === index));
        dots.forEach((d, n) => {
            const on = n === index;
            if (on) d.setAttribute('aria-current', 'true');
            else d.removeAttribute('aria-current');
            const bar = d.querySelector('[data-bar]');
            bar.classList.toggle('w-8', on);
            bar.classList.toggle('bg-brand', on);
            bar.classList.toggle('w-2.5', !on);
            bar.classList.toggle('bg-control', !on);
            bar.classList.toggle('group-hover:bg-brand', !on);
        });
        schedule();
    };

    playButton.addEventListener('click', () => {
        playing = !playing;
        playButton.querySelector('[data-icon-pause]').hidden = !playing;
        playButton.querySelector('[data-icon-play]').hidden = playing;
        playButton.querySelector('[data-label]').textContent = playing ? (playButton.dataset.stopLabel || 'Stop automatic slide show') : (playButton.dataset.startLabel || 'Start automatic slide show');
        schedule();
    });
    root.querySelector('[data-prev]').addEventListener('click', () => go(index - 1));
    root.querySelector('[data-next]').addEventListener('click', () => go(index + 1));
    dots.forEach((d, n) => d.addEventListener('click', () => go(n)));

    // Only keyboard focus pauses rotation; clicking a control shouldn't.
    root.addEventListener('focusin', (e) => {
        if (e.target.matches(':focus-visible')) {
            focusWithin = true;
            schedule();
        }
    });
    root.addEventListener('focusout', (e) => {
        if (!root.contains(e.relatedTarget)) {
            focusWithin = false;
            schedule();
        }
    });
    schedule();
}
