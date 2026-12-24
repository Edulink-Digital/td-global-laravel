<?php

namespace App\Support;

/** Class-string recipes shared by the Blade components (ported from components/ui/Button.tsx and motion.ts). */
class Ui
{
    /*
     * Hover and keyboard focus share the same feedback: a 1px lift and a soft shadow; pressing sinks the button
     * back down. Transform/colour/shadow only. Arrow icons opt in to a nudge with the global `arrow-nudge` class.
     */
    private const BUTTON_BASE = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-control px-6 py-2.5 text-sm font-semibold uppercase tracking-[0.08em] '
        .'transition-[background-color,color,border-color,box-shadow,translate] duration-(--duration-hover) ease-out-quart '
        .'hover:-translate-y-px focus-visible:-translate-y-px active:translate-y-0 active:duration-75 '
        .'disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0';

    private const BUTTON_VARIANTS = [
        'gold' => 'bg-gold text-on-gold hover:bg-white hover:shadow-lift focus-visible:shadow-lift',
        'primary' => 'bg-brand text-white hover:bg-brand-dark hover:shadow-lift focus-visible:shadow-lift',
        'outline' => 'border border-navy-900 text-navy-900 hover:bg-action hover:text-white hover:shadow-lift',
        'outline-light' => 'border border-white text-white hover:bg-white hover:text-navy-900',
        'ghost' => 'text-navy-900 underline-offset-4 hover:underline',
    ];

    /*
     * One card system for the whole public site.
     *  - card:     the surface every light card shares (radius, border, white, soft shadow). Static cards stop here.
     *  - cardLink: add to a card that is a link or holds one. It lifts 4px, deepens the shadow and tints the border;
     *              the same hover also applies on keyboard focus inside. Photos inside zoom (x-photo `zoom`), and
     *              arrows nudge (`arrow-nudge`). A card that does nothing when clicked must NOT use it.
     * Timing comes from the --duration-* and --ease-* tokens in app.css, so every card moves the same way.
     */
    private const CARD = 'rounded-card border border-line bg-white shadow-sm';

    private const CARD_LINK = 'group relative transition-[translate,box-shadow,border-color] duration-(--duration-enter) ease-out-quart '
        .'hover:-translate-y-1 hover:border-brand/40 hover:shadow-lift focus-within:-translate-y-1 focus-within:border-brand/40 focus-within:shadow-lift spot-card';

    /** Dark call-out panels on the brand blue (quote steps, sample tracking, transport estimate, contact). */
    private const PANEL = 'on-dark rounded-card bg-brand-dark p-6 text-white sm:p-8';

    /** Filter chips (stage filters on the staff Shipments page): on = the chosen one, off = another choice, empty = a choice with nothing in it. */
    private const CHIP_BASE = 'inline-flex min-h-11 items-center gap-2 rounded-full border px-4 text-[0.9375rem] font-semibold transition-colors duration-150';

    private const CHIP_VARIANTS = [
        'on' => 'border-navy-900 bg-action text-white',
        'off' => 'border-line bg-surface text-navy-900 hover:border-navy-900',
        'empty' => 'border-line bg-surface text-muted hover:border-navy-900 hover:text-navy-900',
    ];

    private const PHOTO_FRAME = 'group relative overflow-hidden rounded-card spot';

    /* Theme 2 (Haulage): square-ish amber buttons in the condensed display face, flat white cards with an amber edge on hover. */
    private const HAUL_BUTTON_BASE = 'inline-flex min-h-12 items-center justify-center gap-2 rounded-control px-7 py-3 font-display text-lg font-semibold '
        .'transition-[background-color,color,border-color] duration-(--duration-hover) ease-out-quart '
        .'disabled:cursor-not-allowed disabled:opacity-60';

    private const HAUL_BUTTON_VARIANTS = [
        'gold' => 'bg-amber text-asphalt hover:bg-white',
        'primary' => 'bg-amber text-asphalt hover:bg-asphalt hover:text-white',
        'outline' => 'border-2 border-asphalt text-asphalt hover:bg-asphalt hover:text-white',
        'outline-light' => 'border-2 border-white text-white hover:bg-white hover:text-asphalt',
        'ghost' => 'text-asphalt hover:text-navy-700',
    ];

    private const HAUL = [
        'card' => 'rounded-card bg-white',
        'cardLink' => 'group relative border-b-4 border-b-transparent transition-[border-color] duration-(--duration-enter) ease-out-quart hover:border-b-amber focus-within:border-b-amber',
        'panel' => 'on-dark rounded-card bg-asphalt p-6 text-white sm:p-8',
        'photoFrame' => 'group relative overflow-hidden rounded-card',
    ];

    public static function class(string $name, string $variant = 'primary'): string
    {
        if (Theme::current() === 'haul') {
            if ($name === 'button') {
                return self::HAUL_BUTTON_BASE.' '.(self::HAUL_BUTTON_VARIANTS[$variant] ?? self::HAUL_BUTTON_VARIANTS['primary']);
            }
            if (isset(self::HAUL[$name])) {
                return self::HAUL[$name];
            }
        }

        return match ($name) {
            'button' => self::BUTTON_BASE.' '.(self::BUTTON_VARIANTS[$variant] ?? self::BUTTON_VARIANTS['primary']),
            'chip' => self::CHIP_BASE.' '.(self::CHIP_VARIANTS[$variant] ?? self::CHIP_VARIANTS['off']),
            'card' => self::CARD,
            'cardLink' => self::CARD_LINK,
            'panel' => self::PANEL,
            'photoFrame' => self::PHOTO_FRAME,
            default => '',
        };
    }
}
