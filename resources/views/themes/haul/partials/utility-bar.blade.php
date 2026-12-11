{{-- Theme 2 top bar: address and hours on the left, social links and staff login on the right, on asphalt. --}}
@php
    $address = site('contact.address');
    $hours = site('contact.hours');
@endphp
<aside aria-label="Office and account" class="on-dark bg-asphalt text-[0.9375rem] text-on-dark-muted print:hidden">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-2 sm:px-6 lg:px-8">
        <ul class="flex flex-wrap items-center gap-x-6 gap-y-1">
            @if (is_filled($address))
                <li class="flex items-center gap-2"><x-lucide name="map-pin" class="size-4 text-amber" /><span>{{ $address }}</span></li>
            @endif
            @if (is_filled($hours))
                <li class="hidden items-center gap-2 md:flex"><x-lucide name="clock" class="size-4 text-amber" /><span>{{ $hours }}</span></li>
            @endif
        </ul>
        <div class="flex items-center gap-4">
            @php($social = array_values(array_filter([['facebook', 'Facebook'], ['x', 'X (Twitter)'], ['linkedin', 'LinkedIn']], fn ($i) => site('social.'.$i[0]))))
            @if ($social)
                <ul aria-label="Social media" class="hidden items-center gap-1.5 sm:flex">
                    @foreach ($social as [$key, $name])
                        <li>
                            <a href="{{ safe_url(site('social.'.$key)) }}" target="_blank" rel="noopener noreferrer" class="grid size-8 place-items-center rounded-control bg-amber text-asphalt transition-colors hover:bg-white pointer-coarse:size-11">
                                <x-brand-icon :name="$key" class="size-4" />
                                <span class="sr-only">{{ site('name') }} on {{ $name }} {{ label('a11y.newTab') }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
            <a href="/staff/login" class="inline-flex items-center py-1.5 hover:text-white pointer-coarse:min-h-11">{{ label('buttons.staffLogin') }}</a>
        </div>
    </div>
</aside>
