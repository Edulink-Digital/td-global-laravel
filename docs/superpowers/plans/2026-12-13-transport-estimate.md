# Transport Estimate Implementation Plan

> **For agentic workers:** executed inline with superpowers:executing-plans. No commits until the owner says "Push it".

**Goal:** A rough transport cost estimate on `/calculator`, with rates and distances editable in admin.

**Architecture:** `resources/content/transport.php` holds places, roads, India routes and load types.
`App\Support\Transport` finds distances (shortest path) and applies the formula; the page embeds its
distance table so the browser only does the sum.

**Spec:** `docs/superpowers/specs/2026-12-13-transport-estimate-design.md`,
`docs/superpowers/specs/2026-12-13-road-distances.md`

## Global Constraints
- `base + kg/1000 × (hillKm × hillRate + plainKm × plainRate)`, ±`spread`% (15), rounded to Nu. 100.
- Rates start blank; a blank needed rate gives no figure ("Contact us"). No invented rates.
- Both themes; `php artisan view:cache` passes.

## Review Focus
Blank rate, over-weight, same source and destination, unknown place in the quote link, admin save round trip.

## Tasks
1. **Data and logic:** `transport.php`, `app/Support/Transport.php` with `routes(): array<"from|to", [hill, plain]>`,
   `estimate(string $load, string $from, string $to, float $kg): ?array{low,high,hill,plain}`,
   `planLabel(string $load, string $from, string $to, float $kg): ?string`. Test: `tests/Feature/TransportEstimateTest.php`.
2. **Admin:** transport section on `PricingPage`; labels editable on `ButtonsAndForms`.
3. **Website:** `pages/transport-form.blade.php`, `initTransport` in `resources/js/calculator.js`,
   `PageController::quote` builds the plan line.
4. **Verify:** phpunit, build, view:cache, preview in both themes.
