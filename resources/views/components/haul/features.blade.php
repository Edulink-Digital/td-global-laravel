{{-- Theme 2: three task blocks that overlap the foot of the hero: track, quote, what is included. --}}
@php
    $items = [
        ['icon' => 'package-search', 'title' => 'Track a shipment', 'body' => 'Enter your tracking number and see where your clearance stands.', 'href' => '/track', 'link' => 'Track now', 'tone' => 'bg-asphalt-2 text-white on-dark', 'iconTone' => 'bg-amber text-asphalt', 'linkTone' => 'text-amber'],
        ['icon' => 'file-text', 'title' => 'Get a quote', 'body' => 'Tell us about your cargo and a broker replies with a price.', 'href' => '/quote', 'link' => label('buttons.getQuote'), 'tone' => 'bg-amber text-asphalt', 'iconTone' => 'bg-asphalt text-amber', 'linkTone' => 'text-asphalt'],
        ['icon' => 'file-check-2', 'title' => 'See what’s included', 'body' => 'What the full container package covers, and the documents we need from you.', 'href' => '/pricing', 'link' => label('buttons.seeIncluded'), 'tone' => 'bg-asphalt text-white on-dark', 'iconTone' => 'bg-amber text-asphalt', 'linkTone' => 'text-amber'],
    ];
@endphp
<section aria-label="Quick tasks" class="relative z-10 -mt-24 sm:-mt-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <ul data-reveal-group class="grid md:grid-cols-3">
            @foreach ($items as $it)
                <li class="group relative flex gap-5 p-7 lg:p-9 {{ $it['tone'] }}">
                    <span aria-hidden="true" class="grid size-14 shrink-0 place-items-center rounded-control {{ $it['iconTone'] }}"><x-lucide :name="$it['icon']" class="size-7" /></span>
                    <div>
                        <h2 class="font-display text-xl font-bold">{{ $it['title'] }}</h2>
                        <p class="mt-2">{{ $it['body'] }}</p>
                        <a href="{{ $it['href'] }}" class="mt-4 inline-flex items-center gap-2 font-display text-base font-semibold after:absolute after:inset-0 {{ $it['linkTone'] }}">{{ $it['link'] }}<x-lucide name="arrow-right" class="arrow-nudge size-4" /></a>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
