@php
    $routes = \App\Support\Transport::routes();
    $loads = content('transport.loads');
    $places = collect(content('transport.places'))->sort()->values();
    $origins = collect(content('transport.indiaRoutes'))->pluck('from')->unique();
    $data = ['routes' => $routes, 'loads' => $loads, 'spread' => (float) content('transport.spread')];
    $radioCard = 'flex min-h-11 cursor-pointer items-center gap-3 rounded-control border border-control bg-white px-4 py-3 transition-[border-color,box-shadow] duration-(--duration-hover) hover:border-navy-900 hover:shadow-sm has-[:checked]:border-2 has-[:checked]:border-brand has-[:focus-visible]:outline has-[:focus-visible]:outline-3 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-brand';
    $input = 'mt-2 block min-h-11 w-full rounded-control border border-control bg-white px-3 text-base aria-[invalid=true]:border-2 aria-[invalid=true]:border-error';
@endphp
<div data-transport data-estimate='@json($data)' class="grid gap-10 lg:grid-cols-[1.2fr_1fr]">
    <form class="grid content-start gap-8" aria-label="{{ label('transportForm.title') }}" action="/quote" method="get">
        <fieldset>
            <legend class="font-semibold text-navy-900">{{ label('transportForm.loadLegend') }}</legend>
            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                @foreach ($loads as $load)
                    <label class="{{ $radioCard }}">
                        <input type="radio" name="load" value="{{ $load['key'] }}" @checked($loop->first) class="size-5 shrink-0 accent-brand focus-visible:outline-none">
                        <span class="font-semibold">{{ $load['name'] }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="transport-from" class="font-semibold text-navy-900">{{ label('transportForm.fromLabel') }}</label>
                <select id="transport-from" name="from" class="{{ $input }}">
                    <option value="">{{ label('transportForm.choose') }}</option>
                    <optgroup label="{{ label('transportForm.bhutanGroup') }}">
                        @foreach ($places as $place)<option>{{ $place }}</option>@endforeach
                    </optgroup>
                    <optgroup label="{{ label('transportForm.indiaGroup') }}">
                        @foreach ($origins as $place)<option>{{ $place }}</option>@endforeach
                    </optgroup>
                </select>
            </div>
            <div>
                <label for="transport-to" class="font-semibold text-navy-900">{{ label('transportForm.toLabel') }}</label>
                <select id="transport-to" name="to" class="{{ $input }}">
                    <option value="">{{ label('transportForm.choose') }}</option>
                    @foreach ($places as $place)<option>{{ $place }}</option>@endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="transport-kg" class="font-semibold text-navy-900">{{ label('transportForm.weightLabel') }}</label>
            <p id="transport-kg-error" data-kg-error hidden class="mt-1 text-sm font-semibold text-error">{{ label('transportForm.weightError') }}</p>
            <input id="transport-kg" name="kg" type="number" inputmode="decimal" min="1" max="100000" step="any" class="{{ $input }} sm:w-48">
        </div>
    </form>

    <div class="self-start {{ ui('panel') }}">
        <h3 class="font-display text-2xl font-semibold">{{ label('transportForm.estimateTitle') }}</h3>
        <output for="transport-from transport-to transport-kg" aria-live="polite" class="mt-4 block">
            <span data-prompt class="block text-on-dark-muted">{{ label('transportForm.prompt') }}</span>
            <span data-figure hidden class="block font-display text-3xl font-semibold tabular-nums sm:text-4xl"></span>
            <span data-contact hidden class="block text-gold">{{ label('transportForm.contactResult') }}</span>
        </output>
        <p data-distance hidden class="mt-4 text-on-dark-muted">{{ label('transportForm.distance') }}: <span data-km class="text-white"></span> km</p>
        <p data-border hidden class="mt-3 text-sm text-gold">{{ label('transportForm.border') }}</p>
        <p class="mt-6 border-t border-line-dark pt-6 text-sm text-on-dark-muted">{{ label('transportForm.disclaimer') }}</p>
        <x-button-link href="/quote#quote-form" variant="gold" class="mt-6 w-full" data-quote>{{ label('transportForm.button') }}</x-button-link>
    </div>
</div>
