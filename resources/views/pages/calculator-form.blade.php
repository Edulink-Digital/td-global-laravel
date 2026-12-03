@php
    $rates = content('containers');
    $first = $rates['sizes'][0];
    $initial = \App\Support\Rates::estimate((string) $first['key'], 10);
    $radioCard = 'flex min-h-11 cursor-pointer items-center gap-3 rounded-control border border-control bg-white px-4 py-3 transition-[border-color,box-shadow] duration-(--duration-hover) hover:border-navy-900 hover:shadow-sm has-[:checked]:border-2 has-[:checked]:border-brand has-[:focus-visible]:outline has-[:focus-visible]:outline-3 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-brand';
    $input = 'mt-2 block min-h-11 w-40 rounded-control border border-control bg-white px-3 text-base aria-[invalid=true]:border-2 aria-[invalid=true]:border-error';
    $nu = fn (int $n) => \App\Support\Rates::nu($n);
@endphp
<div data-calculator data-rates='@json($rates)' class="grid gap-10 lg:grid-cols-[1.2fr_1fr]">
    <form class="grid content-start gap-8" aria-label="Cost calculator" onsubmit="return false">
        <fieldset>
            <legend class="font-semibold text-navy-900">{{ label('calculatorForm.sizeLegend') }}</legend>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                @foreach ($rates['sizes'] as $s)
                    <label class="{{ $radioCard }}">
                        <input type="radio" name="size" value="{{ $s['key'] }}" @checked($loop->first) class="size-5 shrink-0 accent-brand focus-visible:outline-none">
                        <span class="font-semibold">{{ $s['name'] }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div>
            <label for="calc-weight" class="font-semibold text-navy-900">{{ label('calculatorForm.weightLabel') }}</label>
            <p id="calc-weight-hint" class="mt-1 text-sm text-muted">{{ label('calculatorForm.weightHint') }}</p>
            <p id="calc-weight-error" data-weight-error hidden class="mt-1 text-sm font-semibold text-error">{{ label('calculatorForm.weightError') }}</p>
            <input id="calc-weight" name="weight" type="number" inputmode="decimal" min="0.1" max="100" step="any" value="10" aria-describedby="calc-weight-hint" class="{{ $input }}">
        </div>

        <div>
            <label for="calc-nights" class="font-semibold text-navy-900">{{ label('calculatorForm.nightsLabel') }}</label>
            <p id="calc-nights-hint" class="mt-1 text-sm text-muted">{{ label('calculatorForm.nightsHint', ['rate' => $nu((int) $rates['detentionPerNight'])]) }}</p>
            <p id="calc-nights-error" data-nights-error hidden class="mt-1 text-sm font-semibold text-error">{{ label('calculatorForm.nightsError') }}</p>
            <input id="calc-nights" name="nights" type="number" inputmode="numeric" min="0" max="365" step="1" value="0" aria-describedby="calc-nights-hint" class="{{ $input }}">
        </div>
    </form>

    <div class="on-dark self-start rounded-card bg-brand-dark p-6 text-white sm:p-8 lg:sticky lg:top-28">
        <h2 class="font-display text-2xl font-semibold">{{ label('calculatorForm.estimateTitle') }}</h2>
        <output for="calc-weight calc-nights" aria-live="polite" class="mt-4 block">
            <span data-result-ok>
                <span data-total class="block font-display text-4xl font-semibold sm:text-5xl">{{ $nu($initial['total']) }}</span>
                <span class="mt-1 block text-on-dark-muted">{{ label('calculatorForm.estimateCaption') }}</span>
            </span>
            <span data-result-over hidden class="block text-gold">{{ label('calculatorForm.overResult') }}</span>
            <span data-result-bad hidden class="block text-gold">{{ label('calculatorForm.badResult') }}</span>
        </output>
        <dl data-breakdown class="mt-6 grid grid-cols-[1fr_auto] gap-x-4 gap-y-2 border-t border-line-dark pt-6 text-on-dark-muted">
            <dt>{{ label('calculatorForm.packagePrice') }} (<span data-size>{{ $first['name'] }}</span>, <span data-band>{{ $initial['band']['label'] }}</span>)</dt>
            <dd data-price class="text-right text-white">{{ $nu((int) $initial['band']['price']) }}</dd>
            <dt>{{ label('calculatorForm.detention') }} (<span data-nights>0</span>)</dt>
            <dd data-detention class="text-right text-white">{{ $nu(0) }}</dd>
        </dl>
        <p class="mt-6 text-sm text-on-dark-muted">{{ label('calculatorForm.disclaimer') }} <a href="/pricing#included" class="font-semibold text-white">{{ label('calculatorForm.includedLink') }}</a></p>
        <x-button-link href="/quote" variant="gold" class="mt-6 w-full">{{ label('buttons.exactQuote') }}</x-button-link>
    </div>
</div>
