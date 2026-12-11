{{-- Theme 2: the three newest guides as news cards. --}}
@php($all = collect(\App\Support\Content::articles())->sortByDesc('date')->values())
@if ($all->count())
    <section aria-labelledby="blog-heading" class="py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <x-section-heading id="blog-heading" :eyebrow="content('home.sections.blog.eyebrow')" :title="content('home.sections.blog.title')" />
                <x-button-link href="/blog" variant="outline">{{ label('buttons.allArticles') }}</x-button-link>
            </div>
            <ul data-reveal-group class="mt-14 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($all->take(3) as $a)
                    <li><x-article-card :article="$a" /></li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
