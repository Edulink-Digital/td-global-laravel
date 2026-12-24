@props(['headingLevel' => 'h2'])
@php($sizeHeading = $headingLevel === 'h1' ? 'h2' : 'h3')
<section aria-labelledby="pricing-heading" class="py-20 lg:py-28">
    <x-container>
        <x-section-heading id="pricing-heading" :as="$headingLevel" :eyebrow="content('home.sections.pricing.eyebrow')" :title="content('home.sections.pricing.title')" />
        <p class="mt-3 text-muted">{{ content('home.sections.pricing.note') }}</p>
        <ul data-reveal-group class="mt-10 grid gap-6 lg:grid-cols-2 lg:gap-8">
            @foreach (content('containers.sizes') as $size)
                @php($max = \App\Support\Rates::maxWeight($size))
                <li class="flex flex-wrap items-center justify-between gap-6 border border-line p-6 sm:p-8 {{ ui('card') }}">
                    <div>
                        <{{ $sizeHeading }} class="font-display text-2xl font-semibold text-navy-900">{{ $size['name'] }}</{{ $sizeHeading }}>
                        @if ($max)<p class="mt-1 text-muted">Up to {{ $max }} tonnes of cargo</p>@endif
                    </div>
                    <x-button-link href="/quote?container={{ rawurlencode($size['key']) }}">{{ label('buttons.getQuote') }}<span class="sr-only"> for a {{ $size['name'] }}</span></x-button-link>
                </li>
            @endforeach
        </ul>
    </x-container>
</section>
