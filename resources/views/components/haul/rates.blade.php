{{-- Theme 2 rates: one pricing table per container size (content/containers.php), the opening price on an asphalt head. --}}
@php($sizes = content('containers.sizes'))
<section aria-labelledby="pricing-heading" class="py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading id="pricing-heading" align="center" :eyebrow="content('home.sections.pricing.eyebrow')" :title="content('home.sections.pricing.title')">
            <x-slot:intro><p>{{ content('home.sections.pricing.note') }}</p></x-slot:intro>
        </x-section-heading>
        <ul data-reveal-group class="mx-auto mt-16 grid max-w-5xl gap-8 md:grid-cols-2">
            @foreach ($sizes as $i => $size)
                @php($from = min(array_column($size['bands'], 'price')))
                <li class="flex flex-col bg-steel">
                    <div class="on-dark bg-asphalt px-8 py-8 text-white">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="font-display text-3xl font-bold">{{ $size['name'] }}</h3>
                            <x-lucide name="container" class="size-9 text-amber" />
                        </div>
                        <p class="mt-4 font-display text-5xl font-bold text-amber tabular-nums"><span class="text-2xl text-on-dark">From </span>{{ \App\Support\Rates::nu((int) $from) }}</p>
                        <p class="mt-1 text-on-dark">Full package, Kolkata to Gelephu</p>
                    </div>
                    <table class="w-full flex-1 text-left">
                        <caption class="sr-only">{{ $size['name'] }} rates by cargo weight</caption>
                        <thead><tr class="text-muted"><th scope="col" class="px-8 pb-2 pt-6 font-semibold">Cargo weight</th><th scope="col" class="px-8 pb-2 pt-6 text-right font-semibold">Price</th></tr></thead>
                        <tbody>
                            @foreach ($size['bands'] as $band)
                                <tr class="odd:bg-white"><td class="px-8 py-4 font-semibold text-asphalt">{{ $band['label'] }}</td><td class="px-8 py-4 text-right font-display text-xl font-bold text-asphalt tabular-nums">{{ \App\Support\Rates::nu((int) $band['price']) }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="px-8 pb-8 pt-4"><x-button-link href="/quote?plan={{ rawurlencode($size['name']) }}" class="w-full">{{ label('buttons.getQuote') }}<span class="sr-only"> for a {{ $size['name'] }}</span></x-button-link></div>
                </li>
            @endforeach
        </ul>
        <p data-reveal class="mt-10 text-center text-lg">Vehicle detention: {{ \App\Support\Rates::nu((int) content('containers.detentionPerNight')) }} per night. <a href="/pricing#included" class="font-semibold text-asphalt">What the full package includes</a> · <a href="/calculator" class="font-semibold text-asphalt">Cost calculator</a></p>
    </div>
</section>
