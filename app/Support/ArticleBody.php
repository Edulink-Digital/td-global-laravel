<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * An article's text. Articles edited in the rich editor keep it as HTML in `content`; the ones that shipped with the
 * site (and any not edited since) keep the older `body` sections (heading, paragraphs, bullet list).
 */
class ArticleBody
{
    /** Cleaned HTML for the page. Both kinds go through the same cleaner, so saving without edits changes nothing. */
    public static function html(array $article): HtmlString
    {
        $content = trim((string) ($article['content'] ?? ''));

        return RichText::html($content !== '' ? $content : self::fromSections($article['body'] ?? [], '/blog/'.($article['slug'] ?? '')));
    }

    /** Plain text, for the site search. */
    public static function text(array $article): string
    {
        $content = trim((string) ($article['content'] ?? ''));

        return $content !== '' ? RichText::plain($content) : RichText::plain(self::fromSections($article['body'] ?? []));
    }

    /** The older sections as HTML: what the editor opens with for an article not yet edited in it. */
    public static function fromSections(array $sections, ?string $ownPath = null): string
    {
        $html = '';
        foreach ($sections as $block) {
            if (filled($block['heading'] ?? null)) {
                $html .= '<h2>'.e($block['heading']).'</h2>';
            }
            $html .= RichText::fromParagraphs($block['paragraphs'] ?? [], null, $block['list'] ?? null);
        }

        return RichText::withoutLinksTo($html, $ownPath);
    }
}
