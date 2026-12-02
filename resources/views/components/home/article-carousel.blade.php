{{-- The three newest articles as a news grid (the full list lives on /blog). --}}
@php($latest = collect(\App\Support\Content::articles())->sortByDesc('date')->take(3)->values())
<ul data-reveal-group class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
    @foreach ($latest as $a)
        <li><x-article-card :article="$a" /></li>
    @endforeach
</ul>
