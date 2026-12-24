{{--
    Theme 2 hero: the three home slides (content/home.php) as a full-width photo slider. Each slide shows its first
    photo under a dark wash, with the line, headline, text and button on the left. Arrows and bars switch slides; it
    advances every 7 seconds unless paused, and never moves for people who ask for reduced motion
    (resources/js/haul.js). Without script the first slide shows.
--}}
@php($slides = content('home.slides'))
<section aria-roledescription="carousel" aria-label="Highlights" data-haul-slider class="on-dark relative isolate h-[min(88svh,46rem)] min-h-[44rem] sm:min-h-[40rem] overflow-hidden bg-asphalt text-white">
    <h1 class="sr-only">{{ page_text('home.heading') }}</h1>
    @foreach ($slides as $i => $slide)
        <div data-slide @if ($i === 0) data-active @endif role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($slides) }}" class="haul-slide absolute inset-0">
            <div class="absolute inset-0 -z-10 overflow-hidden"><x-photo :name="$slide['photos'][0]" sizes="100vw" :decorative="true" :priority="$i === 0" /></div>
            <div aria-hidden="true" class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgb(31_38_46/0.92)_0%,rgb(31_38_46/0.75)_45%,rgb(31_38_46/0.2)_100%)]"></div>
            <div class="mx-auto flex h-full max-w-7xl flex-col justify-center px-4 pb-44 sm:px-6 sm:pb-48 lg:px-8">
                <div class="max-w-2xl">
                    <p class="haul-rise flex items-center gap-3 font-display text-lg font-semibold text-amber"><span aria-hidden="true" class="haul-rule"></span>{{ $slide['eyebrow'] }}</p>
                    <h2 class="haul-rise mt-5 font-display text-balance text-[clamp(2.25rem,4.6vw,4rem)] font-bold leading-[1.05]">{{ $slide['title'] }}</h2>
                    <div class="haul-rise">
                        <p class="mt-6 max-w-xl text-lg text-on-dark sm:text-xl">{{ $slide['body'] }}</p>
                        <div class="mt-9 flex flex-wrap gap-3">
                            <x-button-link :href="$slide['cta']['href']">{{ $slide['cta']['label'] }}<x-lucide name="arrow-right" class="arrow-nudge size-5" /></x-button-link>
                            <x-button-link href="/track" variant="outline-light">Track shipment</x-button-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="absolute inset-x-0 bottom-28 z-10 sm:bottom-32">
        <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 sm:px-6 lg:px-8">
            <button type="button" data-prev class="grid size-12 place-items-center rounded-control bg-white/15 text-white transition-colors hover:bg-amber hover:text-asphalt"><x-lucide name="chevron-left" class="size-6" /><span class="sr-only">{{ label('a11y.prevSlide') }}</span></button>
            <button type="button" data-next class="grid size-12 place-items-center rounded-control bg-white/15 text-white transition-colors hover:bg-amber hover:text-asphalt"><x-lucide name="chevron-right" class="size-6" /><span class="sr-only">{{ label('a11y.nextSlide') }}</span></button>
            <div class="ml-3 flex gap-2">
                @foreach ($slides as $i => $slide)
                    <button type="button" data-dot="{{ $i }}" @if ($i === 0) aria-current="true" @endif class="group grid h-11 w-10 place-items-center"><span class="block h-1.5 w-full bg-white/40 transition-colors group-aria-[current=true]:bg-amber"></span><span class="sr-only">Slide {{ $i + 1 }}</span></button>
                @endforeach
            </div>
            <button type="button" data-pause class="ml-auto grid size-12 place-items-center rounded-control text-white hover:text-amber">
                <span data-icon-pause><x-lucide name="pause" class="size-5" /></span><span data-icon-play hidden><x-lucide name="play" class="size-5" /></span>
                <span class="sr-only" data-pause-label>{{ label('a11y.stopSlides') }}</span>
            </button>
        </div>
    </div>
</section>
