<?php

namespace App\Filament\Support;

use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;
use Filament\Forms\Components\TextInput;

/**
 * A YouTube or Vimeo video inside an article. The editor stores only the link; the player is built here from the
 * video's id, so nothing typed into the editor ever reaches the page as raw HTML.
 */
class VideoBlock extends RichContentCustomBlock
{
    public static function getId(): string
    {
        return 'video';
    }

    public static function getLabel(): string
    {
        return 'Video (YouTube or Vimeo)';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalDescription('Paste the link of a YouTube or Vimeo video. It plays inside the article.')
            ->schema([
                TextInput::make('url')->label('Video link')->required()->maxLength(300)
                    ->placeholder('https://www.youtube.com/watch?v=…')
                    ->rule(fn () => function (string $attribute, mixed $value, \Closure $fail) {
                        if (! self::embedUrl((string) $value)) {
                            $fail('Use a YouTube or Vimeo video link.');
                        }
                    }),
                TextInput::make('caption')->label('Caption (optional)')->maxLength(200),
            ]);
    }

    public static function getPreviewLabel(array $config): string
    {
        $caption = trim((string) ($config['caption'] ?? ''));

        return 'Video: '.($caption !== '' ? $caption : ($config['url'] ?? ''));
    }

    public static function toPreviewHtml(array $config): ?string
    {
        return '<p style="padding:1rem;border:1px dashed #999;border-radius:.5rem">▶ Video: '.e($config['url'] ?? '').'</p>';
    }

    public static function toHtml(array $config, array $data): ?string
    {
        $src = self::embedUrl((string) ($config['url'] ?? ''));
        if (! $src) {
            return null;
        }
        $caption = trim((string) ($config['caption'] ?? ''));

        return '<figure class="rich-video"><div class="rich-video-frame"><iframe src="'.e($src).'" title="'.e($caption !== '' ? $caption : 'Video').'" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div>'
            .($caption !== '' ? '<figcaption>'.e($caption).'</figcaption>' : '').'</figure>';
    }

    /** The player address for a YouTube or Vimeo link, or null for anything else. */
    public static function embedUrl(string $url): ?string
    {
        $url = trim($url);
        if (preg_match('~^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return "https://www.youtube-nocookie.com/embed/{$m[1]}";
        }
        if (preg_match('~^https?://(?:www\.|player\.)?vimeo\.com/(?:video/)?(\d{6,12})~', $url, $m)) {
            return "https://player.vimeo.com/video/{$m[1]}";
        }

        return null;
    }
}
