@extends('layouts.app', [
    'title' => $article['title'],
    'description' => $article['excerpt'],
    'canonical' => '/blog/'.$article['slug'],
    'ogType' => 'article',
    'ogImageSrc' => article_image($article)['src'],
    'ogImageAlt' => article_image($article)['alt'],
    'pageType' => 'WebPage',
    'noindex' => ! ($article['published'] ?? true),
])

@section('content')
    @unless ($article['published'] ?? true)
        <p role="status" class="bg-gold px-4 py-3 text-center font-semibold text-on-gold">Draft. Only admins can see this article. Switch it to Published in the admin to show it to visitors.</p>
    @endunless
    <x-page-header :title="$article['title']" :path="'/blog/'.$article['slug']" :crumbs="[['label' => 'Blog', 'href' => '/blog'], ['label' => $article['title']]]">
        <x-slot:intro>
            <p>{{ $article['category'] }} · {{ is_filled($article['author']) ? $article['author'] : site('name') }} · <time datetime="{{ $article['date'] }}">{{ format_date($article['date']) }}</time></p>
            @php($updated = ! empty($article['updated']) ? $article['updated'] : $article['date'])
            <p class="mt-1 text-base">{{ label('common.lastUpdated') }}: <time datetime="{{ $updated }}">{{ format_date($updated) }}</time></p>
        </x-slot:intro>
    </x-page-header>
    <x-json-ld :data="\App\Support\Seo::article($article)" />
    <x-container class="max-w-3xl py-16 lg:py-20">
        <article>
            <div class="relative aspect-[16/9] overflow-hidden rounded-card">
                <x-photo :picture="article_image($article)" sizes="(min-width: 768px) 720px, 100vw" :priority="true" />
            </div>
            <p class="mt-10 text-xl text-ink">{{ $article['excerpt'] }}</p>
            {{-- Cleaned HTML: from the rich editor (images, links, tables, videos) or the older sections. --}}
            <div class="rich-content mt-8 text-lg">{{ \App\Support\ArticleBody::html($article) }}</div>
            <div class="mt-12 rounded-card bg-sand p-6">
                <p class="font-display text-xl font-semibold text-navy-900">{{ page_text('blog.ctaTitle') }}</p>
                <p class="mt-2 text-muted">{{ page_text('blog.ctaText') }}</p>
                <x-button-link href="/quote" class="mt-4">{{ page_text('blog.ctaButton') }}</x-button-link>
            </div>
        </article>
        <a href="/blog" class="group/back mt-10 inline-flex min-h-11 items-center gap-2 font-semibold text-brand hover:text-brand-dark">
            <x-lucide name="arrow-left" class="size-4 transition-transform duration-(--duration-hover) group-hover/back:-translate-x-1 group-focus-visible/back:-translate-x-1" />
            {{ label('buttons.allArticles') }}
        </a>
    </x-container>
@endsection
