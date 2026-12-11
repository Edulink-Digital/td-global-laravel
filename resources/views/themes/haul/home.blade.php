{{-- Theme 2 (Haulage) home page. Title and description come from the layout; the page only adds its canonical URL. --}}
@extends('layouts.app', ['canonical' => '/'])

@section('content')
    <x-haul.hero />
    <x-haul.features />
    <x-haul.about />
    <x-haul.services />
    <x-haul.process />
    <x-haul.facts />
    <x-haul.rates />
    <x-haul.cta />
    <x-haul.tips-faq />
    <x-haul.articles />
    <x-home.partners />
    <x-home.contact />
@endsection
