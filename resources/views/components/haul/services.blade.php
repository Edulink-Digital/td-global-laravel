{{-- Theme 2 services: centred heading, six service cards on steel, and a link to all of them. --}}
@php($services = content('services'))
<section aria-labelledby="services-heading" class="bg-steel py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading id="services-heading" align="center" :eyebrow="content('home.sections.services.eyebrow')" :title="content('home.sections.services.title')">
            <x-slot:intro><p>{{ content('home.sections.services.intro') }}</p></x-slot:intro>
        </x-section-heading>
        <ul data-reveal-group class="mt-20 grid gap-x-8 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
            @foreach (array_slice($services, 0, 6) as $s)
                <li><x-service-card :service="$s" /></li>
            @endforeach
        </ul>
        <div class="mt-14 text-center"><x-button-link href="/services" variant="outline">All {{ count($services) }} services</x-button-link></div>
    </div>
</section>
