{{--
    Theme 2 process: the four clearance steps (content/process.php) set along a road. A dashed amber centre line runs
    through numbered stops (the steps are a real sequence), from documents to delivery, over a dark-washed road photo.
--}}
@php($steps = content('process'))
<section aria-labelledby="process-heading" class="on-dark relative isolate overflow-hidden bg-asphalt py-24 text-white lg:py-32">
    <div aria-hidden="true" class="absolute inset-0 -z-10 opacity-25"><x-photo name="heroRoad" sizes="100vw" :decorative="true" /></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading id="process-heading" :dark="true" align="center" :eyebrow="content('home.sections.why.eyebrow')" :title="content('home.sections.why.title')">
            <x-slot:intro><p>{{ content('home.sections.why.intro') }}</p></x-slot:intro>
        </x-section-heading>
        <ol data-reveal-group class="relative mt-20 grid gap-12 lg:grid-cols-4 lg:gap-8">
            <li aria-hidden="true" class="haul-road absolute left-8 top-8 hidden h-1 w-[calc(100%-4rem)] lg:block"></li>
            @foreach ($steps as $i => $step)
                <li class="relative flex gap-6 lg:block">
                    <span class="relative grid size-16 shrink-0 place-items-center rounded-full bg-amber font-display text-3xl font-bold text-asphalt">{{ $i + 1 }}</span>
                    <div>
                        <h3 class="font-display text-2xl font-bold lg:mt-6">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-on-dark">{{ $step['body'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
        <div class="mt-16 flex flex-wrap justify-center gap-3">
            <x-button-link href="/quote">{{ label('buttons.requestQuote') }}</x-button-link>
            <x-button-link href="/track" variant="outline-light">Track shipment</x-button-link>
        </div>
    </div>
</section>
