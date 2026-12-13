/* Cost calculator: container size and cargo weight give the full-package price; detention nights are added on top. */
const grouping = new Intl.NumberFormat('en-IN', { maximumFractionDigits: 0 });
const nu = (n) => `Nu. ${grouping.format(n)}`;

export function initCalculator() {
    const root = document.querySelector('[data-calculator]');
    if (!root) return;
    const rates = JSON.parse(root.dataset.rates);
    const form = root.querySelector('form');
    const weightInput = form.elements.weight;
    const nightsInput = form.elements.nights;
    const $ = (sel) => root.querySelector(sel);

    const check = (input, id, ok) => {
        $(`[data-${id}-error]`).hidden = ok;
        if (ok) input.removeAttribute('aria-invalid');
        else input.setAttribute('aria-invalid', 'true');
        input.setAttribute('aria-describedby', ok ? `calc-${id}-hint` : `calc-${id}-hint calc-${id}-error`);
        return ok;
    };

    const render = () => {
        const size = rates.sizes.find((s) => String(s.key) === form.elements.size.value) ?? rates.sizes[0];
        const weight = Number(weightInput.value);
        const nights = Number(nightsInput.value || 0);
        const weightOk = check(weightInput, 'weight', weightInput.value !== '' && weight > 0 && weight <= 100);
        const nightsOk = check(nightsInput, 'nights', Number.isInteger(nights) && nights >= 0 && nights <= 365 && !nightsInput.validity.badInput);
        const valid = weightOk && nightsOk;
        const band = valid ? size.bands.find((b) => weight <= Number(b.upTo)) : null;

        $('[data-result-ok]').hidden = !band;
        $('[data-breakdown]').hidden = !band;
        $('[data-result-over]').hidden = !(valid && !band);
        $('[data-result-bad]').hidden = valid;
        if (!band) return;

        const detention = nights * Number(rates.detentionPerNight);
        $('[data-total]').textContent = nu(Number(band.price) + detention);
        $('[data-size]').textContent = size.name;
        $('[data-band]').textContent = band.label;
        $('[data-price]').textContent = nu(Number(band.price));
        $('[data-nights]').textContent = nights;
        $('[data-detention]').textContent = nu(detention);
    };
    form.addEventListener('input', render);
    form.addEventListener('change', render);
    render();
}

/* Rough transport estimate: the same sum as App\Support\Transport::estimate, over the distance table the page carries. */
export function initTransport() {
    const root = document.querySelector('[data-transport]');
    if (!root) return;
    const { routes, loads, spread } = JSON.parse(root.dataset.estimate);
    const form = root.querySelector('form');
    const { load, from, to, kg } = form.elements;
    const $ = (sel) => root.querySelector(sel);
    const quote = $('[data-quote]');
    const given = (v) => v !== '' && v !== null && !Number.isNaN(Number(v));

    const render = () => {
        const weight = Number(kg.value);
        const badWeight = kg.validity.badInput || (kg.value !== '' && !(weight > 0 && weight <= 100000));
        $('[data-kg-error]').hidden = !badWeight;
        if (badWeight) kg.setAttribute('aria-invalid', 'true');
        else kg.removeAttribute('aria-invalid');

        const trip = routes[`${from.value}|${to.value}`];
        const complete = Boolean(from.value && to.value && kg.value !== '' && !badWeight);
        const type = loads.find((l) => l.key === load.value);
        let range = null;
        if (complete && trip && type && !(given(type.maxKg) && weight > Number(type.maxKg))) {
            const [hill, plain] = trip;
            if (given(type.base) && (!hill || given(type.hillRate)) && (!plain || given(type.plainRate))) {
                const amount = Number(type.base) + (weight / 1000) * (hill * Number(type.hillRate) + plain * Number(type.plainRate));
                range = [-1, 1].map((side) => nu(Math.round((amount * (1 + (side * spread) / 100)) / 100) * 100));
            }
        }

        $('[data-prompt]').hidden = complete;
        $('[data-figure]').hidden = !range;
        $('[data-figure]').textContent = range ? range.map((v) => v.replace(' ', '\u00a0')).join(' – ') : '';
        $('[data-contact]').hidden = !complete || Boolean(range);
        $('[data-distance]').hidden = !trip;
        $('[data-km]').textContent = trip ? trip[0] + trip[1] : '';
        $('[data-border]').hidden = !(trip && trip[1]);
        quote.href = trip && complete ? `/quote?${new URLSearchParams(new FormData(form))}` : '/quote';
    };
    form.addEventListener('input', render);
    form.addEventListener('change', render);
    form.addEventListener('submit', (e) => e.preventDefault());
    render();
}

/** Certificate viewer: a native <dialog>; a click on the dimmed backdrop closes it (Escape and Close already do). */
export function initCertificates() {
    document.querySelectorAll('li:has(> button[data-open-dialog])').forEach((card) => {
        const dialog = card.querySelector('dialog');
        card.querySelector('[data-open-dialog]').addEventListener('click', () => dialog.showModal());
        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) dialog.close();
        });
    });
}
