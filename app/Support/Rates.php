<?php

namespace App\Support;

/** Container rates and the cost calculator's sum. */
class Rates
{
    /** The container with this key ("20" or "40"), or the first one. */
    public static function size(string $key): array
    {
        $sizes = content('containers.sizes');

        return collect($sizes)->firstWhere('key', $key) ?? $sizes[0];
    }

    /** `band` and `total` are null when the weight is above what the table covers: that load needs a quote. */
    public static function estimate(string $key, float $weight, int $nights = 0): array
    {
        $band = collect(self::size($key)['bands'])->first(fn ($b) => $weight <= $b['upTo']);
        $detention = max(0, $nights) * (int) content('containers.detentionPerNight');

        return ['band' => $band, 'detention' => $detention, 'total' => $band ? (int) $band['price'] + $detention : null];
    }

    /** Every priced package, named the way a quote request records it: "40 ft container, 0 – 19 MT". */
    public static function packages(): array
    {
        $out = [];
        foreach (content('containers.sizes') as $size) {
            foreach ($size['bands'] as $band) {
                $out[] = ['name' => $size['name'].', '.$band['label'], 'price' => (int) $band['price']];
            }
        }

        return $out;
    }

    /** "Nu. 2,00,000" with Indian digit grouping (last three digits, then pairs), like Intl "en-IN". */
    public static function nu(int $n): string
    {
        $s = (string) abs($n);
        if (strlen($s) > 3) {
            $head = substr($s, 0, -3);
            $s = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $head).','.substr($s, -3);
        }

        return 'Nu. '.($n < 0 ? '−' : '').$s;
    }
}
