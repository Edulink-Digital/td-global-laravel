<?php

namespace App\Support;

use App\Filament\Support\VideoBlock;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Support\HtmlString;

/**
 * An article's text. Articles edited in the rich editor keep it as HTML in `content`; the ones that shipped with the
 * site (and any not edited since) keep the older `body` sections (heading, paragraphs, bullet list).
 */
class ArticleBody
{
    /** The article text for the page: cleaned HTML (scripts and unknown tags are removed), images and videos included. */
    public static function html(array $article): HtmlString
    {
        $content = trim((string) ($article['content'] ?? ''));

        // Both kinds go through the same cleaner, so saving an article without edits leaves its page exactly as it was.
        return new HtmlString(self::renderer($content !== '' ? $content : self::fromSections($article['body'] ?? [], '/blog/'.($article['slug'] ?? '')))->toHtml());
    }

    /** Plain text, for the site search. */
    public static function text(array $article): string
    {
        $content = trim((string) ($article['content'] ?? ''));
        if ($content !== '') {
            return trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $content)))));
        }

        return implode(' ', array_merge(...array_map(fn ($b) => array_merge([$b['heading'] ?? ''], $b['paragraphs'] ?? [], $b['list'] ?? []), $article['body'] ?? [[]])));
    }

    /** The older sections as HTML: what the editor opens with for an article that has not been edited in it yet. */
    public static function fromSections(array $sections, ?string $ownPath = null): string
    {
        $html = '';
        foreach ($sections as $block) {
            if (filled($block['heading'] ?? null)) {
                $html .= '<h2>'.e($block['heading']).'</h2>';
            }
            foreach ($block['paragraphs'] ?? [] as $para) {
                $html .= '<p>'.link_text((string) $para).'</p>';
            }
            if (! empty($block['list'])) {
                $html .= '<ul>'.implode('', array_map(fn ($li) => '<li><p>'.link_text((string) $li).'</p></li>', $block['list'])).'</ul>';
            }
        }

        // Automatic links never point at the article itself (on the page that happens by itself; in the admin it doesn't).
        if ($ownPath) {
            $html = preg_replace('~<a href="'.preg_quote(e($ownPath), '~').'"[^>]*>(.*?)</a>~s', '$1', $html);
        }

        return $html;
    }

    public static function renderer(string $content): RichContentRenderer
    {
        return RichContentRenderer::make($content)
            ->fileAttachmentsDisk('media')
            ->fileAttachmentsVisibility('public')
            ->customBlocks([VideoBlock::class]);
    }
}
