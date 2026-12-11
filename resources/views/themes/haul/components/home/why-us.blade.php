{{-- Theme 2 why us: heading on the left, the three reasons as left-aligned rows with square amber icons (the original uses centred cards with round icons). --}}
@php
    $icons = ['expertise' => 'award', 'regulatory' => 'landmark', 'tracking' => 'radar'];
@endphp
<section aria-labelledby="why-heading" class="py-24 lg:py-32">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[1fr_1.3fr] lg:gap-20 lg:px-8">
        <x-section-heading id="why-heading" :eyebrow="content('home.sections.why.eyebrow')" :title="content('home.sections.why.title')">
            <x-slot:intro><p>{{ content('home.sections.why.intro') }}</p></x-slot:intro>
        </x-section-heading>
        <ul data-reveal-group class="grid gap-4">
            @foreach (content('site.whyUs') as $item)
                <li class="flex gap-5 rounded-control bg-steel p-6 sm:p-7">
                    <span aria-hidden="true" class="grid size-14 shrink-0 place-items-center rounded-control bg-amber text-asphalt">
                        <x-lucide :name="$icons[$item['icon']] ?? 'check'" class="size-7" />
                    </span>
                    <div>
                        <h3 class="font-display text-2xl font-bold text-asphalt">{{ $item['title'] }}</h3>
                        <p class="mt-1 text-muted">{{ $item['body'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
