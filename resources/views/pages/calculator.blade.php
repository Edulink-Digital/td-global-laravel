@extends('layouts.app', [
    'title' => page_text('calculator.metaTitle'),
    'description' => page_text('calculator.metaDescription'),
    'canonical' => '/calculator',
    'pageType' => 'WebPage',
])

@section('content')
    <x-page-header :title="page_text('calculator.title')" path="/calculator" :crumbs="[['label' => 'Cost calculator']]">
        <x-slot:intro><p>{{ page_text('calculator.intro') }}</p></x-slot:intro>
    </x-page-header>
    <section id="transport" aria-labelledby="transport-heading" class="scroll-mt-28 py-16 lg:py-24">
        <x-container>
            <h2 id="transport-heading" class="font-display text-3xl font-semibold text-navy-900">{{ label('transportForm.title') }}</h2>
            <p class="mt-3 mb-10 max-w-2xl text-muted">{{ label('transportForm.intro') }}</p>
            @include('pages.transport-form')
        </x-container>
    </section>
    <section id="container" aria-labelledby="container-heading" class="scroll-mt-28 bg-sand py-16 lg:py-24">
        <x-container>
            <h2 id="container-heading" class="font-display text-3xl font-semibold text-navy-900">{{ label('calculatorForm.title') }}</h2>
            <p class="mt-3 mb-10 max-w-2xl text-muted">{{ label('calculatorForm.intro') }}</p>
            @include('pages.calculator-form')
        </x-container>
    </section>
@endsection
