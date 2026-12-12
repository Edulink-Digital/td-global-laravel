{{--
    Theme 2: amber square buttons instead of blue circles.
    Floating email + WhatsApp buttons, bottom right on every page (email above WhatsApp).
    Sits below the header/menus (z-30 < z-40) and is hidden when printing. The footer reserves room under its last
    row (pb-32) and the page has scroll-padding-bottom, so nothing, including a keyboard-focused control, is left
    hidden behind the buttons. The focus ring is two-tone so it shows on light and dark sections.
--}}
@php
    $whatsapp = whatsapp_url(site('contact.whatsapp'));
    $button = 'inline-flex size-12 items-center justify-center rounded-control shadow-lift '
        .'transition-[transform,background-color] duration-(--duration-hover) ease-out-quart '
        .'hover:-translate-y-0.5 focus-visible:-translate-y-0.5 active:translate-y-0 '
        .'focus-visible:outline-gold focus-visible:outline-offset-4 focus-visible:ring-4 focus-visible:ring-asphalt';
@endphp
<nav aria-label="Quick contact" class="fixed right-4 bottom-4 z-30 print:hidden sm:right-6 sm:bottom-6">
    <ul class="flex flex-col gap-3">
        <li>
            <a href="mailto:{{ site('contact.email') }}" class="{{ $button }} bg-amber text-asphalt hover:bg-asphalt hover:text-amber">
                <x-lucide name="mail" class="size-6" />
                <span class="sr-only">{{ label('a11y.emailUs') }}</span>
            </a>
        </li>
        @if ($whatsapp)
            <li>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="{{ $button }} bg-whatsapp text-white hover:bg-whatsapp-dark">
                    <x-brand-icon name="whatsapp" class="size-7" />
                    <span class="sr-only">{{ label('buttons.whatsapp') }} {{ label('a11y.newTab') }}</span>
                </a>
            </li>
        @endif
    </ul>
</nav>
