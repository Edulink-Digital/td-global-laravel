<?php

use App\Support\Content;
use App\Support\FormState;
use App\Support\Ui;
use Carbon\Carbon;

if (! function_exists('site')) {
    /** The `site` block from resources/content/site.php. Pass a dotted key, e.g. site('contact.email'). */
    function site(?string $key = null): mixed
    {
        return $key === null ? Content::site() : data_get(Content::site(), $key);
    }
}

if (! function_exists('content')) {
    /** A content file, or one key of it: content('site.plans'), content('faq'). */
    function content(string $key): mixed
    {
        [$file, $rest] = array_pad(explode('.', $key, 2), 2, null);

        return $rest === null ? Content::load($file) : data_get(Content::load($file), $rest);
    }
}

if (! function_exists('content_text')) {
    /** Wording from a content file with its {curly} words filled in: the company details always, plus anything in `$tokens`. */
    function content_text(string $key, array $tokens = []): mixed
    {
        $value = content($key);
        $tokens += [
            'name' => site('name'), 'shortName' => site('shortName'), 'area' => site('seo.area'), 'region' => site('seo.region'),
            'phone' => site('contact.phone'), 'email' => site('contact.email'), 'address' => site('contact.address'),
            'uen' => site('legal.uen'), 'jurisdiction' => site('legal.jurisdiction'), 'registry' => site('legal.registry'),
            'date' => Carbon::parse(site('legal.incorporated'), 'UTC')->format('j F Y'),
            'year' => date('Y'), 'legalName' => site('legal.name'),
        ];
        $fill = fn (string $text) => strtr($text, array_combine(array_map(fn ($k) => '{'.$k.'}', array_keys($tokens)), array_map('strval', array_values($tokens))));

        return is_array($value) ? array_map(fn ($v) => is_string($v) ? $fill($v) : $v, $value) : (is_string($value) ? $fill($value) : $value);
    }
}

if (! function_exists('page_text')) {
    /** Page wording from resources/content/pages.php (editable in the admin): page_text('about.title'). */
    function page_text(string $key, array $tokens = []): mixed
    {
        return content_text("pages.{$key}", $tokens);
    }
}

if (! function_exists('label')) {
    /** Button text, form labels and form messages from resources/content/labels.php: label('buttons.learnMore'). */
    function label(string $key, array $tokens = []): mixed
    {
        return content_text("labels.{$key}", $tokens);
    }
}

if (! function_exists('safe_url')) {
    /**
     * A link from the admin-edited content, made safe to put in an href: web addresses, mail and phone links, and paths on
     * this site pass; anything else (javascript:, data:...) becomes '#'. Control characters are removed first, because
     * browsers ignore them inside a scheme ("java\tscript:").
     */
    function safe_url(?string $url): string
    {
        $url = preg_replace('/[\x00-\x20\x7F]+/u', '', (string) $url) ?? '';
        if ($url === '') {
            return '#';
        }
        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $url, $m) && ! in_array(strtolower($m[1]), ['http', 'https', 'mailto', 'tel'], true)) {
            return '#';
        }

        return $url;
    }
}

if (! function_exists('is_filled')) {
    /** True when a content value is set and is not a "[PLACEHOLDER]". */
    function is_filled(?string $value): bool
    {
        return $value !== null && trim($value) !== '' && ! preg_match('/^\[.*\]$/', trim($value));
    }
}

if (! function_exists('whatsapp_url')) {
    /** wa.me link for a WhatsApp number in international format, or null when none is set. */
    function whatsapp_url(?string $number): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $number);

        return $digits ? "https://wa.me/{$digits}" : null;
    }
}

if (! function_exists('absolute_url')) {
    /** Absolute URL for a site path, on the canonical origin. */
    function absolute_url(string $path = '/'): string
    {
        return site('url').'/'.ltrim($path, '/');
    }
}

if (! function_exists('image_src')) {
    /** URL of a photo from the image manifest (resources/content/images.php). */
    function image_src(string $key): string
    {
        $img = content('images')[$key];

        if (! empty($img['upload'])) {
            return '/media/'.$img['upload']; // a photo added in the admin panel
        }

        return ! empty($img['local']) ? "/photos/{$img['local']}.jpg" : "/images/{$key}-{$img['unsplashId']}.jpg";
    }
}

if (! function_exists('article_image')) {
    /**
     * An article's featured image: the picture uploaded for it in the admin, or else its photo from the library.
     *
     * @return array{src: string, alt: string, srcset: ?string}
     */
    function article_image(array $article): array
    {
        if (filled($article['cover'] ?? null)) {
            return ['src' => '/media/'.ltrim($article['cover'], '/'), 'alt' => (string) ($article['coverAlt'] ?? '') ?: (string) ($article['title'] ?? ''), 'srcset' => null];
        }
        $key = isset(content('images')[$article['image'] ?? '']) ? $article['image'] : 'heroRoad';

        return ['src' => image_src($key), 'alt' => image_alt($key), 'srcset' => image_srcset($key)];
    }
}

if (! function_exists('image_alt')) {
    function image_alt(string $key): string
    {
        return content('images')[$key]['alt'];
    }
}

if (! function_exists('format_date')) {
    function format_date(string $iso): string
    {
        // Same as Intl.DateTimeFormat('en', {day:'numeric', month:'long', year:'numeric'}): "September 1, 2026".
        return Carbon::parse($iso, 'UTC')->format('F j, Y');
    }
}

if (! function_exists('nav_active')) {
    /** Is this nav link the current page (or a parent of it)? Same rule as the Next.js header. */
    function nav_active(string $href): bool
    {
        $path = '/'.ltrim(request()->path(), '/');
        $path = $path === '/' ? '/' : rtrim($path, '/');

        return $href === '/' ? $path === '/' : ($path === $href || str_starts_with($path, $href.'/'));
    }
}

if (! function_exists('ui')) {
    /** Shared class recipes (buttons, card lift, photo frame), identical to the Next.js components. */
    function ui(string $name, string $variant = 'primary'): string
    {
        return Ui::class($name, $variant);
    }
}

if (! function_exists('form_state')) {
    /** The state a form was left in by the last submit (flashed to the session), or idle. */
    function form_state(string $name): FormState
    {
        $flashed = session("forms.{$name}");

        return $flashed ? FormState::fromArray($flashed) : FormState::idle();
    }
}

if (! function_exists('image_srcset')) {
    /** `srcset` of resized WebP copies for a local photo (made by `npm run photos`), or null when there are none. */
    function image_srcset(string $key): ?string
    {
        $img = content('images')[$key] ?? null;
        if (! $img || ! empty($img['upload']) || empty($img['local'])) {
            return null;
        }
        static $manifest = null;
        $manifest ??= json_decode((string) @file_get_contents(resource_path('content/photo-widths.json')), true) ?: [];
        $widths = $manifest[$img['local']]['widths'] ?? [];

        return $widths ? implode(', ', array_map(fn ($w) => "/photos/w/{$img['local']}-{$w}.webp {$w}w", $widths)) : null;
    }
}

if (! function_exists('link_text')) {
    /**
     * Escapes a sentence and turns the first mention (per page) of a few key phrases into links: our own service and
     * guide pages, and official sources. A page never links to itself. Returns safe HTML.
     */
    function link_text(string $text): \Illuminate\Support\HtmlString
    {
        $rules = [
            // phrase pattern => [href, external?]
            'Harmonized System' => ['https://www.wcoomd.org/en/topics/nomenclature/overview/what-is-the-harmonized-system.aspx', true],
            'customs authorit(?:y|ies)' => ['https://www.drc.gov.bt/', true],
            'tariff \(HS\) codes|HS codes?' => ['/blog/hs-codes-explained', false],
            'commercial invoice' => ['/blog/invoice-and-packing-list-must-match', false],
            'paperwork|documentation' => ['/services/documentation-compliance', false],
            'BAFRA' => ['/services/bafra-clearance', false],
            'import clearance' => ['/services/import-clearance', false],
            'export clearance' => ['/services/export-clearance', false],
            'warehousing' => ['/services/warehousing-storage', false],
            'third-country transit' => ['/services/third-country-transit', false],
            'storage charges' => ['/blog/avoid-storage-charges', false],
            'transport' => ['/services/transport-arrangement', false],
            'liaise with customs|customs release|customs' => ['https://www.drc.gov.bt/', true],
            'dry port|storage' => ['/services/warehousing-storage', false],
        ];
        $here = '/'.trim(request()->path(), '/');
        $used = request()->attributes->get('link_text_used', []);
        $html = e($text);
        foreach ($rules as $pattern => [$href, $external]) {
            if (isset($used[$href]) || $href === $here) {
                continue;
            }
            $attrs = $external ? ' target="_blank" rel="noopener noreferrer"' : '';
            $sr = $external ? '<span class="sr-only"> '.e(label('a11y.newTab')).'</span>' : '';
            $count = 0;
            // Only text outside links already added: never match inside an href or an existing link.
            $parts = preg_split('/(<a\b.*?<\/a>)/s', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
            foreach ($parts as $i => $part) {
                if ($count || str_starts_with($part, '<a ')) {
                    continue;
                }
                $parts[$i] = preg_replace_callback('/\b'.$pattern.'\b/i', function ($m) use ($href, $attrs, $sr) {
                    return '<a href="'.e($href).'"'.$attrs.' class="font-semibold text-brand hover:text-brand-dark">'.$m[0].$sr.'</a>';
                }, $part, 1, $count);
            }
            $html = implode('', $parts);
            if ($count) {
                $used[$href] = true;
            }
        }
        request()->attributes->set('link_text_used', $used);

        return new \Illuminate\Support\HtmlString($html);
    }
}
