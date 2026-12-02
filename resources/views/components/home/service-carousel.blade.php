{{-- The first three services as a card grid (all of them live on /services). --}}
<ul data-reveal-group class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
    @foreach (array_slice(content('services'), 0, 3) as $s)
        <li><x-service-card :service="$s" /></li>
    @endforeach
</ul>
