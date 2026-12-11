/*
 * Theme 2 (Haulage) hero slider: arrows, bars, pause, and a 7-second advance that never runs for people who ask for
 * reduced motion. Only runs where the theme draws [data-haul-slider].
 */
export function initHaulSlider() {
    const root = document.querySelector('[data-haul-slider]');
    if (!root) return;
    const slides = [...root.querySelectorAll('[data-slide]')];
    const dots = [...root.querySelectorAll('[data-dot]')];
    const pause = root.querySelector('[data-pause]');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let index = 0;
    let timer = null;
    let playing = !reduced && slides.length > 1;

    const show = (next) => {
        index = (next + slides.length) % slides.length;
        slides.forEach((s, i) => {
            s.toggleAttribute('data-active', i === index);
            s.inert = i !== index;
        });
        dots.forEach((d, i) => d.setAttribute('aria-current', String(i === index)));
    };
    const schedule = () => {
        clearInterval(timer);
        if (playing) timer = setInterval(() => show(index + 1), 7000);
    };
    const setPlaying = (on) => {
        playing = on;
        pause.querySelector('[data-icon-pause]').hidden = !on;
        pause.querySelector('[data-icon-play]').hidden = on;
        pause.querySelector('[data-pause-label]').textContent = on ? 'Stop automatic slide show' : 'Start automatic slide show';
        schedule();
    };

    root.querySelector('[data-prev]').addEventListener('click', () => { show(index - 1); schedule(); });
    root.querySelector('[data-next]').addEventListener('click', () => { show(index + 1); schedule(); });
    dots.forEach((d, i) => d.addEventListener('click', () => { show(i); schedule(); }));
    pause.addEventListener('click', () => setPlaying(!playing));
    root.addEventListener('focusin', () => clearInterval(timer));
    root.addEventListener('focusout', schedule);
    if (slides.length < 2 || reduced) pause.hidden = true;
    show(0);
    setPlaying(playing);
}
