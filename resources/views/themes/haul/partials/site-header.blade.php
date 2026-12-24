{{--
    Theme 2 header in two tiers: logo with phone, email and office details on white; under it an asphalt menu bar
    with search and an amber "Get a quote" block cut on the diagonal. The bar sticks to the top when scrolling.
    The data-* hooks are the ones resources/js/header.js drives (Company menu, mobile menu, search).
--}}
@php
    $popoverClosed = 'invisible opacity-0 -translate-y-1.5 duration-(--duration-exit) ease-in-quad pointer-events-none';
    $primaryNav = content('site.primaryNav');
    $companyNav = content('site.companyNav');
    $companyActive = collect($companyNav)->contains(fn ($i) => nav_active($i['href']));
    $phone = site('contact.phone');
    $phoneHref = site('contact.phoneHref');
    $email = site('contact.email');
    $link = 'relative inline-flex h-16 items-center whitespace-nowrap px-4 font-display text-base font-semibold text-white transition-colors duration-(--duration-hover) hover:bg-asphalt-2 hover:text-amber';
    $on = 'text-amber after:absolute after:inset-x-4 after:top-0 after:h-1 after:bg-amber';
@endphp
<div class="bg-white">
    <div class="mx-auto flex h-24 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:h-28 lg:px-8">
        <x-logo />
        <ul class="hidden items-center gap-10 lg:flex">
            @if (is_filled($phone))
                <li class="flex items-center gap-3">
                    <span class="grid size-12 place-items-center rounded-control bg-steel text-asphalt"><x-lucide name="phone" class="size-5" /></span>
                    <span class="leading-tight"><span class="block text-[0.9375rem] text-muted">Call us</span>
                        @if ($phoneHref)<a href="tel:{{ $phoneHref }}" class="font-display text-lg font-semibold text-asphalt hover:text-navy-700">{{ $phone }}</a>@else<span class="font-display text-lg font-semibold text-asphalt">{{ $phone }}</span>@endif
                    </span>
                </li>
            @endif
            <li class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-control bg-steel text-asphalt"><x-lucide name="mail" class="size-5" /></span>
                <span class="leading-tight"><span class="block text-[0.9375rem] text-muted">Email us</span><a href="mailto:{{ $email }}" class="font-display text-lg font-semibold text-asphalt hover:text-navy-700">{{ $email }}</a></span>
            </li>
            <li class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-control bg-steel text-asphalt"><x-lucide name="package-search" class="size-5" /></span>
                <span class="leading-tight"><span class="block text-[0.9375rem] text-muted">Your shipment</span><a href="/track" class="font-display text-lg font-semibold text-asphalt hover:text-navy-700">Track it now</a></span>
            </li>
        </ul>
    </div>
</div>

<header data-site-header class="on-dark sticky top-0 z-40 bg-asphalt transition-shadow duration-(--duration-enter)">
    <div class="mx-auto flex h-16 max-w-7xl items-stretch justify-between px-4 sm:px-6 lg:px-8">
        <nav aria-label="Main" class="hidden lg:block">
            <ul class="flex h-16 items-stretch">
                @foreach ($primaryNav as $item)
                    <li><a href="{{ safe_url($item['href']) }}" @if (nav_active($item['href'])) aria-current="page" @endif class="{{ $link }} {{ nav_active($item['href']) ? $on : '' }}">{{ $item['label'] }}</a></li>
                @endforeach
                <li>
                    <div data-company-menu class="relative h-full">
                        <button type="button" data-company-toggle aria-expanded="false" aria-controls="company-menu" class="{{ $link }} gap-1 {{ $companyActive ? $on : '' }}">
                            {{ content('site.companyMenuLabel') }}
                            <x-lucide name="chevron-down" data-chevron class="size-4 transition-transform duration-(--duration-enter) ease-out-quart" />
                        </button>
                        <div data-company-panel class="absolute left-0 top-full z-50 w-56 transition-[opacity,translate,visibility] {{ $popoverClosed }}">
                            <ul id="company-menu" inert class="border-t-4 border-amber bg-white py-2 shadow-lift">
                                @foreach ($companyNav as $item)
                                    @php($active = nav_active($item['href']))
                                    <li><a href="{{ safe_url($item['href']) }}" @if ($active) aria-current="page" @endif class="block px-5 py-2.5 text-base transition-colors hover:bg-steel hover:text-navy-700 {{ $active ? 'bg-steel font-semibold text-asphalt' : 'text-asphalt' }}">{{ $item['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </li>
            </ul>
        </nav>

        <a href="/" class="flex items-center font-display text-lg font-semibold text-white lg:hidden">{{ site('shortName') }}</a>

        <div class="flex items-stretch">
            <div data-collapsible-search class="hidden items-center lg:flex">
                <div id="header-search-panel" data-search-panel inert class="overflow-hidden transition-[width,opacity] duration-200 ease-out-quart w-0 opacity-0">
                    <form role="search" aria-label="Site search" action="/search" class="relative w-60 p-1 pr-2">
                        <label for="header-search-input" class="sr-only">{{ label('a11y.searchLabel') }}</label>
                        <input id="header-search-input" data-search-input type="search" name="q" placeholder="{{ label('a11y.searchPlaceholder') }}" class="h-11 w-full rounded-control border border-line-dark bg-asphalt-2 pl-3 pr-11 text-base text-white placeholder:text-on-dark-muted">
                        <button type="submit" class="absolute inset-y-1 right-2 inline-flex w-11 items-center justify-center text-white hover:text-amber">
                            <x-lucide name="search" class="size-5" /><span class="sr-only">{{ label('a11y.searchButton') }}</span>
                        </button>
                    </form>
                </div>
                <button type="button" data-search-toggle aria-expanded="false" aria-controls="header-search-panel" class="inline-flex h-16 w-14 items-center justify-center text-white transition-colors hover:text-amber">
                    <span data-icon-open><x-lucide name="search" class="size-5" /></span>
                    <span data-icon-close hidden><x-lucide name="x" class="size-5" /></span>
                    <span class="sr-only">{{ label('a11y.searchButton') }}</span>
                </button>
            </div>
            <a href="/quote" class="haul-cut hidden items-center gap-2 bg-amber pl-10 pr-7 font-display text-base font-semibold text-asphalt transition-colors hover:bg-white sm:inline-flex">
                {{ label('buttons.getQuote') }}<x-lucide name="arrow-right" class="arrow-nudge size-5" />
            </a>
            <button type="button" data-mobile-toggle aria-expanded="false" aria-controls="mobile-menu" class="inline-flex w-14 items-center justify-center text-white lg:hidden">
                <span data-icon-open><x-lucide name="menu" class="size-6" /></span>
                <span data-icon-close hidden><x-lucide name="x" class="size-6" /></span>
                <span class="sr-only">{{ label('a11y.menu') }}</span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" data-mobile-panel inert class="absolute inset-x-0 top-full max-h-[calc(100dvh-4rem)] overflow-y-auto border-t-4 border-amber bg-white shadow-lift transition-[opacity,translate,visibility] lg:hidden {{ $popoverClosed }}">
        <nav aria-label="Main menu" class="mx-auto max-w-7xl px-4 py-4 sm:px-6">
            <form role="search" aria-label="Menu search" action="/search" class="relative mb-4">
                <label for="mobile-search" class="sr-only">{{ label('a11y.searchLabel') }}</label>
                <input id="mobile-search" type="search" name="q" placeholder="{{ label('a11y.searchPlaceholder') }}" class="h-12 w-full rounded-control border border-control bg-white pl-3 pr-11 text-base text-ink placeholder:text-muted">
                <button type="submit" class="absolute inset-y-0 right-0 inline-flex w-12 items-center justify-center text-asphalt"><x-lucide name="search" class="size-5" /><span class="sr-only">{{ label('a11y.searchButton') }}</span></button>
            </form>
            <ul class="grid">
                @foreach (array_merge($primaryNav, $companyNav) as $item)
                    @php($active = nav_active($item['href']))
                    <li><a href="{{ safe_url($item['href']) }}" @if ($active) aria-current="page" @endif class="flex min-h-12 items-center border-b border-line px-1 font-display text-lg font-semibold {{ $active ? 'bg-steel text-asphalt' : 'text-asphalt' }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
            <div class="mt-4 grid gap-2 sm:grid-cols-2">
                <x-button-link href="/quote">{{ label('buttons.getQuote') }}</x-button-link>
                <x-button-link href="/track" variant="outline">Track shipment</x-button-link>
            </div>
        </nav>
    </div>
</header>
