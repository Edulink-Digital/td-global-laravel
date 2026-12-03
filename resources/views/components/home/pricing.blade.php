@props(['headingLevel' => 'h2'])
@php($sizeHeading = $headingLevel === 'h1' ? 'h2' : 'h3')
<section aria-labelledby="pricing-heading" class="py-20 lg:py-28">
    <x-container>
        <x-section-heading id="pricing-heading" :as="$headingLevel" :eyebrow="content('home.sections.pricing.eyebrow')" :title="content('home.sections.pricing.title')" />
        <p class="mt-3 text-muted">{{ content('home.sections.pricing.note') }}</p>
        <ul data-reveal-group class="mt-10 grid gap-6 lg:grid-cols-2 lg:gap-8">
            @foreach (content('containers.sizes') as $size)
                <li class="overflow-hidden rounded-card border border-line bg-white shadow-sm">
                    <{{ $sizeHeading }} class="border-b border-line bg-sand px-6 py-4 font-display text-xl font-semibold text-navy-900">{{ $size['name'] }}</{{ $sizeHeading }}>
                    <ul>
                        @foreach ($size['bands'] as $band)
                            @php($name = $size['name'].', '.$band['label'])
                            <li class="grid grid-cols-[1fr_auto] items-center gap-x-4 gap-y-1 border-b border-line px-6 py-4 last:border-b-0 sm:grid-cols-[1fr_auto_auto]">
                                <span class="font-semibold text-navy-900">{{ $band['label'] }}</span>
                                <span class="text-right font-display text-xl font-semibold tabular-nums text-navy-900">{{ \App\Support\Rates::nu((int) $band['price']) }}</span>
                                <a href="/quote?plan={{ rawurlencode($name) }}" class="col-span-2 inline-flex min-h-11 items-center gap-1.5 justify-self-start text-sm font-semibold uppercase tracking-[0.08em] text-brand hover:text-brand-dark sm:col-span-1 sm:justify-self-end">
                                    {{ label('buttons.getQuote') }}<span class="sr-only"> for {{ $name }}</span><x-lucide name="arrow-right" class="arrow-nudge size-4" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ul>
        <p class="mt-6 text-muted">Vehicle detention: {{ \App\Support\Rates::nu((int) content('containers.detentionPerNight')) }} per night. <a href="/pricing#included" class="font-semibold text-brand hover:text-brand-dark">What the full package includes</a></p>
    </x-container>
</section>
