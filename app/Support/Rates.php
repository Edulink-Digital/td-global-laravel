<?php

namespace App\Support;

/** Container packages. The prices are for staff reference in the admin panel; public pages must not show them. */
class Rates
{
    /** Every package by name, the way a quote request records it: "40 ft container, 0 – 19 MT". */
    public static function packages(): array
    {
        $out = [];
        foreach (content('containers.sizes') as $size) {
            foreach ($size['bands'] as $band) {
                $out[] = $size['name'].', '.$band['label'];
            }
        }

        return $out;
    }

    /** The heaviest cargo (tonnes) a container size is offered for, or null when it has no weight bands. */
    public static function maxWeight(array $size): int|float|null
    {
        $limits = array_column($size['bands'] ?? [], 'upTo');

        return $limits ? max($limits) + 0 : null;
    }
}
