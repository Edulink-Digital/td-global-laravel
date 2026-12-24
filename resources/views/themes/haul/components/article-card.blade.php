@props(['article', 'heading' => 'h3'])
{{-- Theme 2 news card: photo with the date on an amber tab, then category, title and excerpt. The whole card is one link. --}}
@php($a = $article)
<article class="haul-tile flex h-full flex-col bg-white {{ ui('card') }} {{ ui('cardLink') }}">
    <div class="relative aspect-[16/10] overflow-hidden">
        <x-photo :picture="article_image($a)" sizes="(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw" :decorative="true" />
        <time datetime="{{ $a['date'] }}" class="absolute left-0 top-5 bg-amber px-4 py-1.5 font-display text-base font-semibold text-asphalt">{{ format_date($a['date']) }}</time>
    </div>
    <div class="flex flex-1 flex-col px-6 pb-7 pt-6 sm:px-8">
        <p class="font-semibold text-muted">{{ $a['category'] }}</p>
        <{{ $heading }} class="mt-2 font-display text-xl font-bold leading-tight text-asphalt">
            <a href="/blog/{{ $a['slug'] }}" class="after:absolute after:inset-0 group-hover:text-navy-700">{{ $a['title'] }}</a>
        </{{ $heading }}>
        <p class="mt-3 flex-1 text-muted">{{ $a['excerpt'] }}</p>
        <p class="mt-5 inline-flex items-center gap-2 font-display text-base font-semibold text-asphalt">{{ label('buttons.readMore') }}<x-lucide name="arrow-right" class="arrow-nudge size-4" /></p>
    </div>
</article>
