@props(['article', 'heading' => 'h3'])
{{-- News-style card (idea from the Globallogistics theme): photo on top, then "CATEGORY · date", a bold title and a short excerpt. The whole card is one link. --}}
@php($a = $article)
<article class="group relative flex h-full flex-col overflow-hidden rounded-card border border-line bg-white shadow-sm {{ ui('cardLift') }}">
    <div class="relative aspect-[4/3] overflow-hidden">
        <x-photo :name="$a['image']" sizes="(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw" :decorative="true" :zoom="true" />
    </div>
    <div class="flex flex-1 flex-col p-6 sm:p-8">
        <p class="flex flex-wrap items-center gap-x-3 text-sm">
            <span class="font-semibold uppercase tracking-[0.1em] text-navy-900">{{ $a['category'] }}</span>
            <span aria-hidden="true" class="size-1 rounded-full bg-gold"></span>
            <time datetime="{{ $a['date'] }}" class="text-muted">{{ format_date($a['date']) }}</time>
        </p>
        <{{ $heading }} class="mt-3 font-display text-xl font-semibold leading-snug text-navy-900 sm:text-2xl">
            <a href="/blog/{{ $a['slug'] }}" class="transition-colors duration-(--duration-hover) after:absolute after:inset-0 group-hover:text-brand">{{ $a['title'] }}</a>
        </{{ $heading }}>
        <p class="mt-3 flex-1 text-muted">{{ $a['excerpt'] }}</p>
        <p class="mt-5 inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.08em] text-brand">
            {{ label('buttons.readMore') }}<x-lucide name="arrow-right" class="arrow-nudge size-4" />
        </p>
    </div>
</article>
