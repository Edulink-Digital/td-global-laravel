@props(['eyebrow' => null, 'title', 'id' => null, 'as' => 'h2', 'dark' => false, 'align' => 'left', 'intro' => null])
{{-- Theme 2 section heading: the eyebrow after a short amber line, the title, then an amber road line. --}}
<div data-reveal {{ $attributes->merge(['class' => ($align === 'center' ? 'mx-auto text-center ' : '').'max-w-2xl']) }}>
    @if ($eyebrow)
        <p class="flex items-center gap-3 font-display text-xl font-semibold {{ $align === 'center' ? 'justify-center' : '' }} {{ $dark ? 'text-amber' : 'text-asphalt' }}"><span aria-hidden="true" class="h-1 w-8 bg-amber"></span>{{ $eyebrow }}</p>
    @endif
    <{{ $as }} @if ($id) id="{{ $id }}" @endif class="mt-1 font-display text-4xl font-bold leading-[1.05] sm:text-5xl {{ $dark ? 'text-white' : 'text-asphalt' }}">{{ $title }}</{{ $as }}>
    <span aria-hidden="true" class="haul-rule mt-5 {{ $align === 'center' ? 'mx-auto' : '' }}"></span>
    @if ($intro)
        <div class="mt-5 text-lg {{ $dark ? 'text-on-dark' : 'text-muted' }}">{{ $intro }}</div>
    @endif
</div>
