@props(['name' => null, 'picture' => null, 'sizes' => '100vw', 'priority' => false, 'decorative' => false, 'zoom' => false])
{{-- A photo from the image manifest (name) or a given picture (['src', 'alt', 'srcset']) that fills its (relatively positioned, sized) parent. --}}
@php($pic = $picture ?? ['src' => image_src($name), 'alt' => image_alt($name), 'srcset' => image_srcset($name)])
<img
    src="{{ $pic['src'] }}"
    @if ($pic['srcset']) srcset="{{ $pic['srcset'] }}" @endif
    alt="{{ $decorative ? '' : $pic['alt'] }}"
    sizes="{{ $sizes }}"
    @if ($priority) fetchpriority="high" loading="eager" @else loading="lazy" @endif
    decoding="async"
    style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent"
    {{ $attributes->merge(['class' => 'object-cover '.($zoom ? 'transition-transform duration-700 ease-out-quart group-hover:scale-[1.04] group-focus-within:scale-[1.04]' : '')]) }}
>
