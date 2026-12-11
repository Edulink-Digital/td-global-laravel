<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

/**
 * Public-site themes. "classic" is the original design and uses the views as they are. Any other theme has a folder
 * under resources/views/themes/<key> whose views are looked up first, so a theme overrides only what it redraws
 * (layout, header, footer, home sections, a few shared components) and every other page falls back to the classic
 * view, restyled by the theme's CSS (body class theme-<key>, resources/css/themes/<key>.css).
 *
 * The live theme is chosen in the admin panel (Company & contact > Website theme). Anyone can preview another theme
 * with ?theme=<key>; the choice is kept in a cookie until ?theme=live.
 */
class Theme
{
    public const COOKIE = 'td_theme_preview';

    /** key => label shown in the admin panel. Add a theme here and give it a views folder and a CSS file. */
    public const THEMES = [
        'classic' => 'Original',
        'haul' => 'Haulage (theme 2)',
    ];

    private static string $current = 'classic';

    /** @var list<string>|null the view paths before any theme was added */
    private static ?array $basePaths = null;

    public static function current(): string
    {
        return self::$current;
    }

    public static function live(): string
    {
        $key = (string) (Content::site()['theme'] ?? 'classic');

        return array_key_exists($key, self::THEMES) ? $key : 'classic';
    }

    /** Pick the theme for this request; returns the preview key to remember, '' to forget it, or null for no change. */
    public static function resolve(Request $request): ?string
    {
        $asked = $request->query('theme');
        $remember = null;
        if (is_string($asked)) {
            $remember = array_key_exists($asked, self::THEMES) ? $asked : '';
        }
        $preview = $remember ?? (string) $request->cookies->get(self::COOKIE, '');
        $key = array_key_exists($preview, self::THEMES) ? $preview : self::live();
        self::use($key);

        return $remember;
    }

    public static function use(string $key): void
    {
        self::$current = array_key_exists($key, self::THEMES) ? $key : 'classic';
        $finder = View::getFinder();
        self::$basePaths ??= $finder->getPaths();
        // Reset to the original paths each time, so a theme from an earlier request in the same process never lingers.
        $finder->setPaths(self::$current === 'classic' ? self::$basePaths : [resource_path('views/themes/'.self::$current), ...self::$basePaths]);
        $finder->flush();
    }
}
