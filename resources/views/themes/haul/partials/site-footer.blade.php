{{-- Theme 2 footer: an amber call strip, then four columns on asphalt, then the copyright line. --}}
@php
    $phone = site('contact.phone');
    $phoneHref = site('contact.phoneHref');
    $email = site('contact.email');
    $address = site('contact.address');
    $hours = site('contact.hours');
    $whatsapp = whatsapp_url(site('contact.whatsapp'));
    $linkClass = 'inline-flex items-center gap-2 py-1.5 text-on-dark-muted transition-colors duration-200 hover:text-amber';
    $latest = collect(\App\Support\Content::articles())->sortByDesc('date')->take(2);
@endphp
<footer class="on-dark bg-asphalt pb-24 text-on-dark-muted">
    <div class="bg-amber text-asphalt">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-6 px-4 py-8 sm:px-6 lg:px-8">
            <p class="font-display text-2xl font-semibold leading-tight">Cargo waiting at the border? Talk to a clearing agent today.</p>
            <div class="flex flex-wrap gap-3">
                @if (is_filled($phone) && $phoneHref)
                    <a href="tel:{{ $phoneHref }}" class="inline-flex min-h-12 items-center gap-2 rounded-control bg-asphalt px-6 font-display text-base font-semibold text-white hover:bg-white hover:text-asphalt"><x-lucide name="phone" class="size-5" />{{ $phone }}</a>
                @endif
                <a href="/quote" class="inline-flex min-h-12 items-center gap-2 rounded-control border-2 border-asphalt px-6 font-display text-base font-semibold hover:bg-asphalt hover:text-white">{{ label('buttons.getQuote') }}</a>
            </div>
        </div>
    </div>

    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8 lg:py-20">
        <div>
            <x-logo :dark="true" />
            <p class="mt-6 max-w-xs">{{ page_text('footer.about') }}</p>
            <x-social-links class="mt-5 flex gap-2" link-class="!rounded-control bg-amber text-asphalt hover:bg-white" />
        </div>

        <nav aria-labelledby="footer-links">
            <h2 id="footer-links" class="font-display text-xl font-semibold text-white">{{ page_text('footer.linksHeading') }}</h2>
            <span aria-hidden="true" class="haul-rule mt-3"></span>
            <ul class="mt-5">
                @foreach (array_merge(content('site.footerLinks'), content('site.footerSecondary')) as $l)
                    <li><a href="{{ safe_url($l['href']) }}" class="{{ $linkClass }}"><x-lucide name="chevron-right" class="size-4 text-amber" />{{ $l['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div>
            <h2 class="font-display text-xl font-semibold text-white">Latest guides</h2>
            <span aria-hidden="true" class="haul-rule mt-3"></span>
            <ul class="mt-5 grid gap-5">
                @foreach ($latest as $a)
                    <li class="group relative flex gap-4">
                        <div class="relative size-16 shrink-0 overflow-hidden rounded-control"><x-photo :name="$a['image']" sizes="64px" :decorative="true" /></div>
                        <div>
                            <a href="/blog/{{ $a['slug'] }}" class="font-semibold leading-snug text-white after:absolute after:inset-0 group-hover:text-amber">{{ $a['title'] }}</a>
                            <p class="mt-1 text-[0.9375rem]"><time datetime="{{ $a['date'] }}">{{ format_date($a['date']) }}</time></p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="font-display text-xl font-semibold text-white">{{ page_text('footer.contactHeading') }}</h2>
            <span aria-hidden="true" class="haul-rule mt-3"></span>
            <address class="mt-5 grid gap-3 not-italic">
                @if (is_filled($address))<span class="flex gap-3"><x-lucide name="map-pin" class="mt-0.5 size-5 shrink-0 text-amber" />{{ $address }}</span>@endif
                @if (is_filled($phone))
                    <span class="flex gap-3"><x-lucide name="phone" class="mt-0.5 size-5 shrink-0 text-amber" />@if ($phoneHref)<a href="tel:{{ $phoneHref }}" class="hover:text-amber">{{ $phone }}</a>@else{{ $phone }}@endif</span>
                @endif
                <span class="flex gap-3"><x-lucide name="mail" class="mt-0.5 size-5 shrink-0 text-amber" /><a href="mailto:{{ $email }}" class="break-all hover:text-amber">{{ $email }}</a></span>
                @if ($whatsapp)
                    <span class="flex gap-3"><x-lucide name="message-circle" class="mt-0.5 size-5 shrink-0 text-amber" /><a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="hover:text-amber">{{ label('buttons.whatsapp') }}<span class="sr-only"> {{ label('a11y.newTab') }}</span></a></span>
                @endif
                @if (is_filled($hours))<span class="flex gap-3"><x-lucide name="clock" class="mt-0.5 size-5 shrink-0 text-amber" />{{ $hours }}</span>@endif
            </address>
        </div>
    </div>

    <div class="bg-navy-950">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-5 text-[0.9375rem] sm:px-6 lg:px-8">
            <p>{{ page_text('footer.copyright') }} <a href="/about#certificates-heading" class="hover:text-white">{{ page_text('footer.viewCertificates') }}</a></p>
            <p>{{ page_text('footer.designedBy') }} <a href="{{ safe_url(site('designer.url')) }}" target="_blank" rel="noopener" class="hover:text-white">{{ site('designer.name') }}<span class="sr-only"> {{ label('a11y.newTab') }}</span></a></p>
        </div>
    </div>
</footer>
