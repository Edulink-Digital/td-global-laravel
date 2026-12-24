{{-- Theme 2 containers: one card per container size, leading to the quote form. Prices are never shown (staff only). --}}
@php($sizes = content('containers.sizes'))
<section aria-labelledby="pricing-heading" class="py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading id="pricing-heading" align="center" :eyebrow="content('home.sections.pricing.eyebrow')" :title="content('home.sections.pricing.title')">
            <x-slot:intro><p>{{ content('home.sections.pricing.note') }}</p></x-slot:intro>
        </x-section-heading>
        <ul data-reveal-group class="mx-auto mt-16 grid max-w-5xl gap-8 md:grid-cols-2">
            @foreach ($sizes as $i => $size)
                @php($max = \App\Support\Rates::maxWeight($size))
                <li class="flex flex-col bg-steel">
                    <div class="on-dark bg-asphalt px-8 py-8 text-white">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="font-display text-2xl font-bold">{{ $size['name'] }}</h3>
                            <x-lucide name="container" class="size-9 text-amber" />
                        </div>
                        @if ($max)<p class="mt-4 text-lg text-on-dark">Up to {{ $max }} tonnes of cargo</p>@endif
                        <p class="text-on-dark">Full package: transport and clearance</p>
                    </div>
                    <div class="p-8"><x-button-link href="/quote?container={{ rawurlencode($size['key']) }}" class="w-full">{{ label('buttons.getQuote') }}<span class="sr-only"> for a {{ $size['name'] }}</span></x-button-link></div>
                </li>
            @endforeach
        </ul>
        <p data-reveal class="mt-10 text-center text-lg"><a href="/pricing#included" class="font-semibold text-asphalt">What the full package includes</a></p>
    </div>
</section>
