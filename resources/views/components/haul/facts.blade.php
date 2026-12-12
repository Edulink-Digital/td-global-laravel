{{-- Theme 2: four plain facts about the service on an amber band. All come from the site's own content. --}}
@php
    $sizes = content('containers.sizes');
    $from = min(array_map(fn ($s) => min(array_column($s['bands'], 'price')), $sizes));
    $facts = [
        ['value' => count(content('services')), 'label' => 'clearance and logistics services'],
        ['value' => count($sizes), 'label' => 'container sizes, 20 ft and 40 ft'],
        ['value' => \App\Support\Rates::nu((int) $from), 'label' => 'for a full package'],
        ['value' => count(\App\Support\Content::articles()), 'label' => 'free guides on customs paperwork'],
    ];
@endphp
<section aria-label="At a glance" class="bg-amber text-asphalt">
    <ul data-reveal-group class="mx-auto grid max-w-7xl gap-8 px-4 py-14 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
        @foreach ($facts as $f)
            <li class="flex items-center gap-4">
                <span class="whitespace-nowrap font-display text-5xl font-bold leading-none tabular-nums">{{ $f['value'] }}</span>
                <span class="max-w-[11rem] font-semibold leading-snug">{{ $f['label'] }}</span>
            </li>
        @endforeach
    </ul>
</section>
