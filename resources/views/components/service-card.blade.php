@props(['service', 'heading' => 'h3', 'priority' => false])
{{-- Same white card as the articles: photo on top, bold title, short summary, "Learn more". The whole card is one link. --}}
@php($s = $service)
<article class="group relative flex h-full flex-col overflow-hidden rounded-card border border-line bg-white shadow-sm {{ ui('cardLift') }}">
    <div class="relative aspect-[4/3] overflow-hidden">
        <x-photo :name="$s['image']" sizes="(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw" :decorative="true" :priority="$priority" :zoom="true" />
        <span aria-hidden="true" class="absolute bottom-0 right-0 inline-flex size-12 items-center justify-center rounded-tl-card bg-gold text-navy-900"><x-lucide name="arrow-up-right" class="size-5" /></span>
    </div>
    <div class="flex flex-1 flex-col p-6 sm:p-8">
        <{{ $heading }} class="font-display text-xl font-semibold leading-snug text-navy-900 sm:text-2xl">
            <a href="/services/{{ $s['slug'] }}" class="transition-colors duration-(--duration-hover) after:absolute after:inset-0 group-hover:text-brand">{{ $s['title'] }}</a>
        </{{ $heading }}>
        <p class="mt-3 flex-1 text-muted">{{ $s['summary'] }}</p>
        <p class="mt-5 inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.08em] text-brand">
            {{ label('buttons.learnMore') }}<span class="sr-only"> about {{ \Illuminate\Support\Str::lower($s['title']) }}</span><x-lucide name="arrow-right" class="arrow-nudge size-4" />
        </p>
    </div>
</article>
