@props(['title', 'crumbs' => [], 'path' => null, 'intro' => null])
{{-- Theme 2 page header: the title over a dark-washed road photo, with the breadcrumb on an amber tab at the foot. --}}
@php
    $trail = array_merge([['label' => 'Home', 'href' => '/']], $crumbs);
    $lastIndex = count($crumbs) - 1;
@endphp
<div class="on-dark relative isolate overflow-hidden bg-asphalt text-white">
    <div aria-hidden="true" class="absolute inset-0 -z-10"><x-photo name="aboutMountainRoad" sizes="100vw" :decorative="true" :priority="true" /></div>
    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-asphalt/80"></div>
    @if ($path)
        <x-json-ld :data="\App\Support\Seo::breadcrumbs(array_map(fn ($c, $i) => ['name' => $c['label'], 'path' => $i === $lastIndex ? $path : ($c['href'] ?? $path)], $crumbs, array_keys($crumbs)))" />
    @endif
    <div class="mx-auto max-w-7xl px-4 pt-20 sm:px-6 lg:px-8 lg:pt-28">
        <h1 class="max-w-4xl text-pretty font-display text-5xl font-bold leading-[1.02] sm:text-6xl">{{ $title }}</h1>
        @if ($intro)
            <div class="mt-5 max-w-2xl text-pretty text-lg text-on-dark lg:text-xl">{{ $intro }}</div>
        @endif
        <nav aria-label="Breadcrumb" class="mt-12">
            <ol class="inline-flex flex-wrap items-center gap-1 rounded-t-control bg-amber px-5 py-2 text-asphalt">
                @foreach ($trail as $i => $c)
                    @php($last = $i === count($trail) - 1)
                    <li class="flex items-center gap-1">
                        @if (! empty($c['href']) && ! $last)
                            <a href="{{ $c['href'] }}" class="inline-block py-1 font-semibold hover:opacity-80">{{ $c['label'] }}</a>
                        @else
                            <span @if ($last) aria-current="page" @endif class="py-1">{{ $c['label'] }}</span>
                        @endif
                        @unless ($last)<x-lucide name="chevron-right" class="size-4" />@endunless
                    </li>
                @endforeach
            </ol>
        </nav>
    </div>
</div>
