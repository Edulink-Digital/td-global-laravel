{{-- Theme 2 call to action: the calculator offer over a dock photo, with the amber price block on the right. --}}
<section aria-labelledby="calc-heading" class="on-dark relative isolate overflow-hidden bg-asphalt text-white">
    <div aria-hidden="true" class="absolute inset-0 -z-10"><x-photo name="heroDock" sizes="100vw" :decorative="true" /></div>
    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-asphalt/85"></div>
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-20 sm:px-6 lg:grid-cols-[1.4fr_1fr] lg:px-8 lg:py-24">
        <x-section-heading id="calc-heading" :dark="true" :eyebrow="content('home.sections.calculator.eyebrow')" :title="content('home.sections.calculator.title')">
            <x-slot:intro><p>{{ content('home.sections.calculator.intro') }}</p></x-slot:intro>
        </x-section-heading>
        <div data-reveal class="flex flex-wrap gap-3 lg:justify-end">
            <x-button-link href="/calculator">{{ content('home.sections.calculator.button') }}<x-lucide name="calculator" class="size-5" /></x-button-link>
            <x-button-link href="/quote" variant="outline-light">{{ label('buttons.exactQuote') }}</x-button-link>
        </div>
    </div>
</section>
