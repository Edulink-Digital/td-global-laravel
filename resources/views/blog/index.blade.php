@extends('layouts.app', [
    'title' => page_text('blog.metaTitle'),
    'description' => page_text('blog.metaDescription'),
    'canonical' => '/blog',
    'pageType' => 'CollectionPage',
])

@section('content')
    <x-page-header :title="page_text('blog.title')" path="/blog" :crumbs="[['label' => 'Blog']]">
        <x-slot:intro><p>{{ page_text('blog.intro') }}</p></x-slot:intro>
    </x-page-header>
    <x-container class="py-16 lg:py-24">
        @if (! count(\App\Support\Content::articles()))
            <p class="text-lg text-muted">{{ page_text('blog.empty') }}</p>
        @endif
        <ul data-reveal-group class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
            @foreach (collect(\App\Support\Content::articles())->sortByDesc('date') as $a)
                <li><x-article-card :article="$a" heading="h2" /></li>
            @endforeach
        </ul>
    </x-container>
@endsection
