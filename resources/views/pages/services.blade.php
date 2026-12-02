@extends('layouts.app', [
    'title' => page_text('services.metaTitle'),
    'description' => page_text('services.metaDescription'),
    'canonical' => '/services',
    'pageType' => 'CollectionPage',
])

@section('content')
    <x-json-ld :data="array_map(fn ($s) => \App\Support\Seo::service($s), content('services'))" />
    <x-page-header :title="page_text('services.title')" path="/services" :crumbs="[['label' => 'Services']]">
        <x-slot:intro><p>{{ page_text('services.intro') }}</p></x-slot:intro>
    </x-page-header>
    <section aria-label="Our services" class="py-16 lg:py-24">
        <x-container>
            <ul data-reveal-group class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                @foreach (content('services') as $i => $s)
                    <li id="{{ $s['slug'] }}" class="scroll-mt-28">
                        <x-service-card :service="$s" heading="h2" :priority="$i < 3" />
                    </li>
                @endforeach
            </ul>
        </x-container>
    </section>
    <x-home.calculator-cta />
@endsection
