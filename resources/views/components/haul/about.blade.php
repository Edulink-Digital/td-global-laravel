{{-- Theme 2 about: a truck photo with an amber block behind it and a registration badge; the intro and the three reasons beside it. --}}
@php
    $intro = e(content('home.sections.about.intro'));
    $phrase = 'clearing agent in Gelephu Mindfulness City';
    $intro = preg_replace('/'.preg_quote($phrase, '/').'/i', '<a href="/clearing-agent-gelephu" class="font-semibold text-asphalt">$0</a>', $intro, 1);
@endphp
<section aria-labelledby="about-heading" class="py-24 lg:py-32">
    <div class="mx-auto grid max-w-7xl items-center gap-16 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div data-reveal class="relative pb-10 pl-10">
            <div aria-hidden="true" class="absolute bottom-0 left-0 h-3/4 w-3/4 bg-amber"></div>
            <div class="relative aspect-[4/3] overflow-hidden rounded-control"><x-photo name="aboutTruck" sizes="(min-width: 1024px) 45vw, 100vw" class="object-[85%_50%]" /></div>
            <div class="on-dark absolute -bottom-2 right-4 max-w-[15rem] bg-asphalt p-6 text-white sm:right-8">
                <p class="font-display text-3xl font-bold text-amber">Gelephu</p>
                <p class="mt-1">Registered clearing agent in Gelephu Mindfulness City, Bhutan</p>
            </div>
        </div>
        <div>
            <x-section-heading id="about-heading" :eyebrow="content('home.sections.about.eyebrow')" :title="content('home.sections.about.title')">
                <x-slot:intro><p>{!! $intro !!}</p></x-slot:intro>
            </x-section-heading>
            <ul data-reveal-group class="mt-8 grid gap-5">
                @foreach (content('site.whyUs') as $item)
                    <li class="flex gap-4">
                        <span aria-hidden="true" class="mt-1 grid size-8 shrink-0 place-items-center rounded-control bg-amber text-asphalt"><x-lucide name="check" class="size-5" /></span>
                        <div><h3 class="font-display text-xl font-bold text-asphalt">{{ $item['title'] }}</h3><p class="text-muted">{{ $item['body'] }}</p></div>
                    </li>
                @endforeach
            </ul>
            <div class="mt-10 flex flex-wrap gap-3">
                <x-button-link href="/about">{{ label('buttons.moreAboutUs') }}</x-button-link>
                <x-button-link href="/contact" variant="outline">{{ label('buttons.contactUs') }}</x-button-link>
            </div>
        </div>
    </div>
</section>
