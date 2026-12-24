{{-- Theme 2: document tips beside a photo, then common questions as an accordion (native <details>). --}}
@php($faq = array_slice(content('faq'), 0, 5))
<section aria-labelledby="tips-heading" class="bg-steel py-24 lg:py-32">
    <div class="mx-auto grid max-w-7xl gap-16 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div>
            <x-section-heading id="tips-heading" :eyebrow="content('home.sections.tips.eyebrow')" :title="content('home.sections.tips.title')">
                <x-slot:intro><p>{{ content('home.sections.tips.intro') }}</p></x-slot:intro>
            </x-section-heading>
            <div data-reveal class="relative mt-10 aspect-[16/9] overflow-hidden rounded-control"><x-photo name="svcDocs" sizes="(min-width: 1024px) 45vw, 100vw" /></div>
            <ul data-reveal-group class="mt-8 grid gap-4">
                @foreach (content('site.docTips') as $tip)
                    <li class="flex gap-4 bg-white p-5"><x-lucide name="file-check" class="size-6 shrink-0 text-amber-dark" /><span>{{ $tip }}</span></li>
                @endforeach
            </ul>
        </div>
        @if (count($faq))
            <div>
                <x-section-heading eyebrow="Questions" title="What people ask us" />
                <div data-reveal-group class="mt-10 grid gap-3">
                    @foreach ($faq as $i => $q)
                        <details class="group bg-white" @if ($i === 0) open @endif>
                            <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-4 px-6 py-4 font-display text-lg font-bold text-asphalt group-open:bg-asphalt group-open:text-white [&::-webkit-details-marker]:hidden">
                                {{ $q['question'] }}
                                <span aria-hidden="true" class="grid size-9 shrink-0 place-items-center rounded-control bg-amber text-asphalt transition-transform group-open:rotate-45"><x-lucide name="plus" class="size-5" /></span>
                            </summary>
                            <div class="rich-content px-6 pb-6 pt-4 text-ink">{{ \App\Support\RichText::html($q['answer']) }}</div>
                        </details>
                    @endforeach
                </div>
                <a href="/clearing-agent-gelephu#faq-heading" class="mt-8 inline-flex items-center gap-2 font-display text-base font-semibold text-asphalt">More questions and answers<x-lucide name="arrow-right" class="arrow-nudge size-4" /></a>
            </div>
        @endif
    </div>
</section>
