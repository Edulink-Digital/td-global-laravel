@props(['headingLevel' => 'h2', 'links' => true])
{{-- `links` adds the "More about us" button and links "clearing agent in Gelephu Mindfulness City" in the intro to the landing page; turn it off on the About page itself. --}}
<section aria-labelledby="about-heading" class="py-20 lg:py-28">
    <x-container class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div data-reveal-group class="grid h-80 grid-cols-2 gap-4 sm:h-[26rem]">
            <div class="{{ ui('photoFrame') }}">
                <x-photo name="aboutTruck" sizes="(min-width: 1024px) 25vw, 50vw" :zoom="true" class="object-[85%_50%]" />
            </div>
            <div class="{{ ui('photoFrame') }} mt-12">
                <x-photo name="aboutMountainRoad" sizes="(min-width: 1024px) 25vw, 50vw" :zoom="true" />
            </div>
        </div>
        <div>
            <x-section-heading id="about-heading" :as="$headingLevel" :eyebrow="content('home.sections.about.eyebrow')" :title="content('home.sections.about.title')">
                <x-slot:intro>
                    @php
                        $intro = e(content('home.sections.about.intro'));
                        if ($links) {
                            $phrase = 'clearing agent in Gelephu Mindfulness City';
                            $intro = preg_replace('/'.preg_quote($phrase, '/').'/i', '<a href="/clearing-agent-gelephu" class="font-semibold text-brand underline decoration-2 underline-offset-4 hover:text-brand-dark">$0</a>', $intro, 1);
                        }
                    @endphp
                    <p>{!! $intro !!}</p>
                </x-slot:intro>
            </x-section-heading>
            @if ($links)
                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2">
                    <x-button-link href="/about" variant="outline">{{ label('buttons.moreAboutUs') }}</x-button-link>
                </div>
            @endif
        </div>
    </x-container>
</section>
