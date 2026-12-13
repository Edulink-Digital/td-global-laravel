<?php

namespace App\Support;

/** Distances and the sum behind the rough transport estimate (content/transport.php). */
class Transport
{
    /**
     * Every trip a visitor can choose, as "From|To" => [hill km, plain km]: any two places inside Bhutan by the
     * shortest road, then the listed routes from India. A pair with no road between them is left out.
     *
     * @return array<string, array{int, int}>
     */
    public static function routes(): array
    {
        $roads = [];
        foreach (content('transport.roads') as $road) {
            $km = (int) $road['km'];
            $leg = ($road['plain'] ?? false) ? [0, $km] : [$km, 0];
            if ($km <= 0) {
                continue;
            }
            foreach ([[$road['from'], $road['to']], [$road['to'], $road['from']]] as [$a, $b]) {
                if (! isset($roads[$a][$b]) || $km < array_sum($roads[$a][$b])) {
                    $roads[$a][$b] = $leg;
                }
            }
        }

        $places = content('transport.places');
        $routes = [];
        foreach ($places as $from) {
            $best = self::shortest($roads, $from);
            foreach ($places as $to) {
                if ($to !== $from && isset($best[$to])) {
                    $routes["{$from}|{$to}"] = $best[$to];
                }
            }
        }
        foreach (content('transport.indiaRoutes') as $route) {
            if ((int) $route['km'] > 0) {
                $routes["{$route['from']}|{$route['to']}"] = [0, (int) $route['km']];
            }
        }

        return $routes;
    }

    /** The load type with this key, or null. */
    public static function load(string $key): ?array
    {
        return collect(content('transport.loads'))->firstWhere('key', $key);
    }

    /**
     * A range in Nu. around base + tonnes x (hill km x hill rate + plain km x plain rate). Null when the trip or load
     * is unknown, the weight is out of range, or a rate the trip needs has not been entered.
     *
     * @return array{low: int, high: int, hill: int, plain: int}|null
     */
    public static function estimate(string $load, string $from, string $to, float $kg): ?array
    {
        $type = self::load($load);
        $trip = self::routes()["{$from}|{$to}"] ?? null;
        if (! $type || ! $trip || $kg <= 0 || (is_numeric($type['maxKg'] ?? null) && $kg > $type['maxKg'])) {
            return null;
        }
        [$hill, $plain] = $trip;
        if (! is_numeric($type['base'] ?? null) || ($hill && ! is_numeric($type['hillRate'] ?? null)) || ($plain && ! is_numeric($type['plainRate'] ?? null))) {
            return null;
        }
        $amount = $type['base'] + $kg / 1000 * ($hill * (float) $type['hillRate'] + $plain * (float) $type['plainRate']);
        $spread = (float) content('transport.spread') / 100;
        $hundreds = fn (float $n) => (int) (round($n / 100) * 100);

        return ['low' => $hundreds($amount * (1 - $spread)), 'high' => $hundreds($amount * (1 + $spread)), 'hill' => $hill, 'plain' => $plain];
    }

    /** The line a quote request carries, "Transport: Siliguri to Gelephu, Truck, 5000 kg"; null unless all of it is known. */
    public static function planLabel(string $load, string $from, string $to, float $kg): ?string
    {
        $type = self::load($load);
        if (! $type || $kg <= 0 || $kg > 100000 || ! isset(self::routes()["{$from}|{$to}"])) {
            return null;
        }

        return mb_substr("Transport: {$from} to {$to}, {$type['name']}, ".round($kg, 2).' kg', 0, 100);
    }

    /** Dijkstra from one place. */
    private static function shortest(array $roads, string $from): array
    {
        $done = [];
        $seen = [$from => [0, 0]];
        while ($seen) {
            $at = null;
            foreach ($seen as $place => $leg) {
                if ($at === null || array_sum($leg) < array_sum($seen[$at])) {
                    $at = $place;
                }
            }
            $done[$at] = $seen[$at];
            unset($seen[$at]);
            foreach ($roads[$at] ?? [] as $next => [$hill, $plain]) {
                $leg = [$done[$at][0] + $hill, $done[$at][1] + $plain];
                if (! isset($done[$next]) && (! isset($seen[$next]) || array_sum($leg) < array_sum($seen[$next]))) {
                    $seen[$next] = $leg;
                }
            }
        }

        return $done;
    }
}
