{{-- What the full package covers, what it does not, the terms and the paperwork (from the company's proposal). --}}
@php($blocks = [['included', 'Included in the full package', 'circle-check', 'text-green-dark'], ['excluded', 'Not included', 'x', 'text-error'], ['terms', 'Terms and conditions', 'file-text', 'text-brand'], ['documents', 'Documents we need from you', 'file-check-2', 'text-brand']])
<section id="included" aria-label="Package details" class="scroll-mt-28 bg-sand py-20 lg:py-28">
    <x-container class="grid gap-6 lg:grid-cols-2 lg:gap-8">
        @foreach ($blocks as [$key, $title, $icon, $colour])
            <div data-reveal class="rounded-card border border-line bg-white p-6 sm:p-8">
                <h2 class="font-display text-2xl font-semibold text-navy-900">{{ $title }}</h2>
                <ul class="mt-5 grid gap-3">
                    @foreach (content('containers.'.$key) as $line)
                        <li class="flex gap-3"><x-lucide :name="$icon" class="mt-1 size-5 shrink-0 {{ $colour }}" /><span>{{ $line }}</span></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </x-container>
</section>
