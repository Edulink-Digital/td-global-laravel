@props(['headingLevel' => 'h2', 'links' => true])
{{--
    Theme 2 about (used on the About page): one large photo on an amber offset block, with the company's registration
    facts on a dark strip under it, instead of the original's two narrow staggered photos. The night-truck photo is
    left out because the page banner already uses it. `links` behaves as in the original.
--}}
@php
    $intro = e(content('home.sections.about.intro'));
    if ($links) {
        $phrase = 'clearing agent in Gelephu Mindfulness City';
        $intro = preg_replace('/'.preg_quote($phrase, '/').'/i', '<a href="/clearing-agent-gelephu">$0</a>', $intro, 1);
    }
    $incorporated = \Illuminate\Support\Carbon::parse(site('legal.incorporated'));
    $facts = [
        ['Incorporated', $incorporated->format('j M Y')],
        ['UEN', site('legal.uen')],
        ['Registered in', site('legal.jurisdiction')],
    ];
@endphp
<section aria-labelledby="about-heading" class="py-24 lg:py-32">
    <div class="mx-auto grid max-w-7xl items-center gap-14 px-4 sm:px-6 lg:grid-cols-[1.15fr_1fr] lg:gap-20 lg:px-8">
        <figure data-reveal class="relative pt-8 pl-8 sm:pt-10 sm:pl-10">
            <div aria-hidden="true" class="absolute top-0 left-0 h-2/3 w-2/3 bg-amber"></div>
            <div class="relative aspect-[4/3] overflow-hidden rounded-control">
                <x-photo name="aboutTruck" sizes="(min-width: 1024px) 50vw, 100vw" class="object-[80%_50%]" />
            </div>
            <figcaption class="on-dark relative grid grid-cols-3 bg-asphalt text-white">
                @foreach ($facts as [$label, $value])
                    <div class="px-4 py-5 sm:px-6 {{ $loop->first ? '' : 'border-l border-white/10' }}">
                        <p class="text-sm text-on-dark-muted">{{ $label }}</p>
                        <p class="mt-1 font-display text-base font-bold leading-tight text-amber sm:text-lg">{{ $value }}</p>
                    </div>
                @endforeach
            </figcaption>
        </figure>
        <div>
            <x-section-heading id="about-heading" :as="$headingLevel" :eyebrow="content('home.sections.about.eyebrow')" :title="content('home.sections.about.title')">
                <x-slot:intro><p>{!! $intro !!}</p></x-slot:intro>
            </x-section-heading>
            <dl class="mt-8 grid gap-5 sm:grid-cols-2">
                <div class="flex gap-4">
                    <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-control bg-steel text-asphalt"><x-lucide name="map-pin" class="size-5" /></span>
                    <div><dt class="text-sm text-muted">Office</dt><dd class="font-semibold text-asphalt">{{ site('contact.address') }}</dd></div>
                </div>
                <div class="flex gap-4">
                    <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-control bg-steel text-asphalt"><x-lucide name="phone" class="size-5" /></span>
                    <div><dt class="text-sm text-muted">Call us</dt><dd><a href="tel:{{ site('contact.phoneHref') }}" class="font-semibold text-asphalt">{{ site('contact.phone') }}</a></dd></div>
                </div>
            </dl>
            <div class="mt-10 flex flex-wrap gap-3">
                <x-button-link href="/quote">{{ label('buttons.requestQuote') }}</x-button-link>
                <x-button-link href="{{ $links ? '/about' : '/contact' }}" variant="outline">{{ $links ? label('buttons.moreAboutUs') : label('buttons.contactUs') }}</x-button-link>
            </div>
        </div>
    </div>
</section>
