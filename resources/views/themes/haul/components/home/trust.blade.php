{{--
    Theme 2 trust band (About page): a split asphalt band. The heading and the eight reasons sit on the left as a
    two-column checklist with amber icons; a dock photo fills the right half to the screen edge. Replaces the
    original's centred heading over eight outlined boxes.
--}}
@php($icons = ['badge' => 'badge-check', 'clock' => 'clock', 'radar' => 'radar', 'headset' => 'headset', 'shield' => 'shield-check', 'award' => 'award', 'lock' => 'lock', 'savings' => 'piggy-bank'])
<section aria-labelledby="trust-heading" class="on-dark relative overflow-hidden bg-asphalt text-white">
    <div class="relative aspect-[16/9] lg:absolute lg:inset-y-0 lg:right-0 lg:aspect-auto lg:w-[42%]">
        <x-photo name="heroDock" sizes="(min-width: 1024px) 42vw, 100vw" class="object-center" />
        <div aria-hidden="true" class="absolute inset-y-0 left-0 hidden w-2 bg-amber lg:block"></div>
    </div>
    <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
        <div class="lg:w-[52%]">
            <x-section-heading id="trust-heading" :dark="true" :title="content('home.sections.trust.title')" />
            <ul data-reveal-group class="mt-10 grid gap-x-8 gap-y-6 sm:grid-cols-2">
                @foreach (content('site.trustBadges') as $b)
                    <li class="flex items-center gap-4">
                        <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-control bg-amber text-asphalt">
                            <x-lucide :name="$icons[$b['icon']] ?? 'check'" class="size-5" />
                        </span>
                        <span class="font-display text-xl font-semibold">{{ $b['label'] }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-12"><x-button-link href="/quote">{{ content('home.sections.trust.button') }}</x-button-link></div>
        </div>
    </div>
</section>
