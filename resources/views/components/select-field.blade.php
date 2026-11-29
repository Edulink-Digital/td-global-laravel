@props(['id', 'name', 'label', 'options', 'value' => null, 'hint' => null, 'error' => null, 'tone' => 'light', 'optional' => false, 'placeholder' => null, 'wrapperClass' => ''])
@php
    $control = ['light' => 'border-control bg-surface text-ink placeholder:text-muted', 'dark' => 'border-control-dark bg-navy-800 text-white placeholder:text-on-dark-muted'][$tone];
    $describedBy = trim(($hint ? "{$id}-hint " : '').($error ? "{$id}-error" : ''));
@endphp
<x-field-shell :id="$id" :label="$label" :hint="$hint" :error="$error" :tone="$tone" :optional="$optional" class="{{ $wrapperClass }}">
    <div class="relative">
    <select
        id="{{ $id }}" name="{{ $name }}"
        @unless ($optional) required @endunless
        @if ($error) aria-invalid="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        class="block w-full cursor-pointer appearance-none rounded-control border py-2.5 pl-3 pr-11 text-base transition-colors duration-200 aria-[invalid=true]:border-2 min-h-11 {{ $control }}"
    >
        <option value="" disabled @selected(! $value)>{{ $placeholder ?? label('common.choose') }}</option>
        @foreach ($options as $o)
            <option value="{{ $o['value'] }}" @selected($value === $o['value'])>{{ $o['label'] }}</option>
        @endforeach
    </select>
    <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 flex w-11 items-center justify-center {{ $tone === 'dark' ? 'text-on-dark-muted' : 'text-brand' }}"><x-lucide name="chevron-down" class="size-5" /></span>
    </div>
</x-field-shell>
