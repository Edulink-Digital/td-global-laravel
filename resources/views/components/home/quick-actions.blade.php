{{-- Three big shortcuts that overlap the bottom of the hero (idea from the Globallogistics theme's floating panels). --}}
@php
    $actions = [
        ['href' => '/quote', 'icon' => 'file-text', 'title' => 'Get a free quote', 'body' => 'Tell us about your cargo and get a clear price.'],
        ['href' => '/track', 'icon' => 'radar', 'title' => 'Track a shipment', 'body' => 'Enter your tracking number for live status.'],
        ['href' => '/pricing', 'icon' => 'file-check-2', 'title' => 'What’s included', 'body' => 'See what the full container package covers.'],
    ];
@endphp
<section aria-label="Quick actions" class="relative z-10 -mt-20 lg:-mt-24">
    <x-container>
        <ul data-reveal-group class="grid gap-4 md:grid-cols-3">
            @foreach ($actions as $a)
                <li>
                    <a href="{{ $a['href'] }}" class="flex h-full items-start gap-4 border-t-4 border-t-gold p-6 {{ ui('card') }} {{ ui('cardLink') }}">
                        <span class="inline-flex size-14 shrink-0 items-center justify-center rounded-full bg-sand text-brand transition-colors duration-(--duration-enter) group-hover:bg-gold group-hover:text-navy-900">
                            <x-lucide :name="$a['icon']" class="size-7" />
                        </span>
                        <span class="min-w-0">
                            <span class="flex items-center gap-2 font-display text-lg font-semibold text-navy-900 transition-colors duration-(--duration-hover) group-hover:text-brand">{{ $a['title'] }}<x-lucide name="arrow-right" class="arrow-nudge size-4 text-brand" /></span>
                            <span class="mt-1 block text-muted">{{ $a['body'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </x-container>
</section>
