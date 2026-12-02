{{-- Three big shortcuts that overlap the bottom of the hero (idea from the Globallogistics theme's floating panels). --}}
@php
    $actions = [
        ['href' => '/quote', 'icon' => 'file-text', 'title' => 'Get a free quote', 'body' => 'Tell us about your cargo and get a clear price.'],
        ['href' => '/track', 'icon' => 'radar', 'title' => 'Track a shipment', 'body' => 'Enter your tracking number for live status.'],
        ['href' => '/calculator', 'icon' => 'calculator', 'title' => 'Cost calculator', 'body' => 'Estimate duties and charges before you ship.'],
    ];
@endphp
<section aria-label="Quick actions" class="relative z-10 -mt-20 lg:-mt-24">
    <x-container>
        <ul data-reveal-group class="grid gap-4 md:grid-cols-3">
            @foreach ($actions as $a)
                <li>
                    <a href="{{ $a['href'] }}" class="group flex h-full items-start gap-4 rounded-card border-t-4 border-gold bg-white p-6 shadow-lift transition-[translate,background-color,color] duration-(--duration-enter) ease-out-quart hover:-translate-y-1 hover:bg-brand-dark focus-visible:-translate-y-1">
                        <span class="inline-flex size-14 shrink-0 items-center justify-center rounded-full bg-sand text-brand transition-colors duration-(--duration-enter) group-hover:bg-gold group-hover:text-navy-900">
                            <x-lucide :name="$a['icon']" class="size-7" />
                        </span>
                        <span class="min-w-0">
                            <span class="flex items-center gap-2 font-display text-lg font-semibold text-navy-900 group-hover:text-white">{{ $a['title'] }}<x-lucide name="arrow-right" class="arrow-nudge size-4 text-brand group-hover:text-gold" /></span>
                            <span class="mt-1 block text-muted group-hover:text-on-dark-muted">{{ $a['body'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </x-container>
</section>
