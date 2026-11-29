{{-- Helpful links shown above the footer on public pages: our own key pages (internal) and official sources (external). --}}
@php
    $current = '/'.trim(request()->path(), '/');
    $internal = array_values(array_filter([
        ['/services', 'Our clearance and logistics services'],
        ['/clearing-agent-gelephu', 'Clearing agent in Gelephu Mindfulness City'],
        ['/pricing', 'Clearance pricing'],
        ['/calculator', 'Clearance cost calculator'],
        ['/track', 'Track your shipment'],
        ['/blog', 'Customs guides and articles'],
        ['/quote', 'Request a free quote'],
    ], fn ($l) => $l[0] !== $current));
    $external = [
        ['https://www.drc.gov.bt/', 'Department of Revenue & Customs, Bhutan', 'Official customs rules, duties and forms'],
        ['https://www.gmc.bt/', 'Gelephu Mindfulness City', 'About the city and its investment framework'],
        ['https://www.wcoomd.org/en/topics/nomenclature/overview/what-is-the-harmonized-system.aspx', 'World Customs Organization: Harmonized System', 'How HS codes classify goods'],
    ];
@endphp
<section aria-labelledby="useful-links-heading" class="border-t border-line bg-surface py-12 print:hidden">
    <x-container>
        <h2 id="useful-links-heading" class="font-display text-2xl font-semibold text-navy-900">Helpful links</h2>
        <div class="mt-6 grid gap-10 md:grid-cols-2">
            <nav aria-label="More from {{ site('shortName') }}">
                <h3 class="font-semibold text-navy-900">More from {{ site('shortName') }}</h3>
                <ul class="mt-3 grid gap-1">
                    @foreach (array_slice($internal, 0, 6) as [$href, $label])
                        <li><a href="{{ $href }}" class="inline-flex min-h-11 items-center font-semibold text-brand hover:text-brand-dark">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <nav aria-label="Official sources">
                <h3 class="font-semibold text-navy-900">Official sources</h3>
                <ul class="mt-3 grid gap-1">
                    @foreach ($external as [$href, $label, $hint])
                        <li>
                            <a href="{{ $href }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 flex-col justify-center font-semibold text-brand hover:text-brand-dark">
                                <span>{{ $label }}<span class="sr-only"> {{ label('a11y.newTab') }}</span></span>
                                <span class="text-sm font-normal text-muted">{{ $hint }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </x-container>
</section>
