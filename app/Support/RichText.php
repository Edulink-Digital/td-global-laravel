<?php

namespace App\Support;

use App\Filament\Support\VideoBlock;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Support\HtmlString;

/**
 * Text written in the admin's rich editor (articles, service pages, FAQ answers, the clearing agent page). Stored as
 * HTML; always shown through the renderer, which removes scripts and anything not made by the editor's own tools.
 */
class RichText
{
    /** Cleaned HTML for the page (pictures and videos included). Plain text from before the editor is shown as paragraphs. */
    public static function html(?string $html): HtmlString
    {
        $html = trim((string) $html);
        if ($html === '') {
            return new HtmlString('');
        }
        return new HtmlString(self::renderer(self::editorHtml($html))->toHtml());
    }

    /** Text written before the editor existed (no tags) becomes one paragraph; editor HTML is left as it is. */
    public static function editorHtml(string $text): string
    {
        $text = trim($text);

        return $text === '' || str_starts_with($text, '<') ? $text : '<p>'.e($text).'</p>';
    }

    /** A service page's main text: from the editor (`content`), or its older paragraphs (`body`). Returns editor HTML. */
    public static function serviceSource(array $service): string
    {
        $content = trim((string) ($service['content'] ?? ''));

        return $content !== '' ? $content : self::fromParagraphs($service['body'] ?? [], null, null, false);
    }

    /** Plain text: for search, Google's structured data and page descriptions. */
    public static function plain(?string $html): string
    {
        $html = (string) $html;

        // A space where one block ends and the next starts (paragraphs, headings, list items, cells); none inside a sentence.
        $html = preg_replace('~<(?:/?(?:p|h[1-6]|li|ul|ol|blockquote|div|figure|figcaption|tr|td|th|table)\b[^>]*|br\s*/?)>~i', ' ', $html) ?? $html;

        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5)) ?? '');
    }

    /**
     * Older plain paragraphs as editor HTML, with the site's automatic links in place. Links that would point at the
     * page itself are left out (on the page that happens by itself; in the admin it doesn't).
     */
    public static function fromParagraphs(array $paragraphs, ?string $ownPath = null, ?array $bullets = null, bool $autoLinks = true): string
    {
        $text = fn ($t) => $autoLinks ? (string) link_text((string) $t) : e((string) $t);
        $html = implode('', array_map(fn ($p) => '<p>'.$text($p).'</p>', array_filter($paragraphs, 'filled')));
        if ($bullets) {
            $html .= '<ul>'.implode('', array_map(fn ($li) => '<li><p>'.$text($li).'</p></li>', $bullets)).'</ul>';
        }

        return self::withoutLinksTo($html, $ownPath);
    }

    /**
     * The site's automatic links (see link_text) added to cleaned HTML on the page itself, where it knows which links the
     * page already has. Text inside links written in the editor is left alone.
     */
    public static function autoLink(HtmlString|string $html): HtmlString
    {
        $parts = preg_split('/(<[^>]+>)/', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        $inLink = 0;
        foreach ($parts as $i => $part) {
            if ($part[0] === '<') {
                $inLink += preg_match('/^<a\b/i', $part) ? 1 : (preg_match('/^<\/a>/i', $part) ? -1 : 0);
                continue;
            }
            if ($inLink === 0 && trim($part) !== '') {
                $parts[$i] = (string) link_text(html_entity_decode($part, ENT_QUOTES | ENT_HTML5));
            }
        }

        return new HtmlString(implode('', $parts));
    }

    public static function withoutLinksTo(string $html, ?string $ownPath): string
    {
        return $ownPath ? preg_replace('~<a href="'.preg_quote(e($ownPath), '~').'"[^>]*>(.*?)</a>~s', '$1', $html) : $html;
    }

    public static function renderer(string $content): RichContentRenderer
    {
        return RichContentRenderer::make($content)
            ->fileAttachmentsDisk('media')
            ->fileAttachmentsVisibility('public')
            ->customBlocks([VideoBlock::class]);
    }
}
