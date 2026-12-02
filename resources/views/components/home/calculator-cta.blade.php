<section aria-labelledby="calc-heading" class="relative overflow-hidden bg-white py-20">
    <div aria-hidden="true" class="absolute inset-y-0 right-0 hidden w-1/2 opacity-40 [mask-image:linear-gradient(to_right,transparent,#000_60%)] lg:block">
        <x-photo name="heroRoad" sizes="50vw" :decorative="true" />
    </div>
    <x-container class="relative">
        <x-section-heading id="calc-heading" :eyebrow="content('home.sections.calculator.eyebrow')" :title="content('home.sections.calculator.title')">
            <x-slot:intro><p>{{ content('home.sections.calculator.intro') }}</p></x-slot:intro>
        </x-section-heading>
        <x-button-link href="/calculator" variant="primary" class="mt-8">{{ content('home.sections.calculator.button') }}</x-button-link>
    </x-container>
</section>
