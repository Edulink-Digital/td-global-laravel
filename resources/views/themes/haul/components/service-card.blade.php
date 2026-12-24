@props(['service', 'heading' => 'h3', 'priority' => false])
{{-- Theme 2 service card: photo, an amber icon tile riding on its lower edge, title, summary and "Learn more". The whole card is one link. --}}
@php
    $s = $service;
    $icons = ['import' => 'package', 'export' => 'ship', 'forwarding' => 'route', 'transport' => 'truck', 'storage' => 'warehouse', 'documents' => 'file-check', 'tariff' => 'scale', 'food' => 'wheat', 'transit' => 'globe'];
@endphp
<article class="haul-tile flex h-full flex-col bg-white {{ ui('card') }} {{ ui('cardLink') }}">
    <div class="relative aspect-[16/10] overflow-hidden">
        <x-photo :name="$s['image']" sizes="(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw" :decorative="true" :priority="$priority" />
    </div>
    <div class="relative flex flex-1 flex-col px-6 pb-7 pt-12 sm:px-8">
        <span aria-hidden="true" class="absolute -top-8 left-6 grid size-16 place-items-center rounded-control bg-amber text-asphalt sm:left-8"><x-lucide :name="$icons[$s['icon'] ?? ''] ?? 'package'" class="size-7" /></span>
        <{{ $heading }} class="font-display text-xl font-bold leading-tight text-asphalt">
            <a href="/services/{{ $s['slug'] }}" class="after:absolute after:inset-0 group-hover:text-navy-700">{{ $s['title'] }}</a>
        </{{ $heading }}>
        <p class="mt-3 flex-1 text-muted">{{ $s['summary'] }}</p>
        <p class="mt-5 inline-flex items-center gap-2 font-display text-base font-semibold text-asphalt">
            {{ label('buttons.learnMore') }}<span class="sr-only"> about {{ \Illuminate\Support\Str::lower($s['title']) }}</span><x-lucide name="arrow-right" class="arrow-nudge size-4" />
        </p>
    </div>
</article>
