# Transport and small-bag cost estimate

## Intent
Website visitors get a rough transport cost, then contact the agency for the real price.
Covers transport within Bhutan and small bags or loads from nearby Indian border towns.

## Goals
- Pick route and load, see a rough price range.
- Staff change rates and routes in admin, without code.
- Every result says it is rough and links to contact the agency.

Not goals: booking, payment, exact quotes, live maps.
Failure: a visitor treats the figure as a fixed price, or sees a made-up number.

## Approaches
- Route price table: one price per route and load. Easy to check, but only covers listed prices.
- **Distance formula (chosen by the owner):** a few rates cover every route. Mountain roads make it rougher.

## Design
Formula: `base charge + tonnes × (hill km × hill rate + plain km × plain rate)`, shown as a
range and rounded to Nu. 100. This follows how RSTA sets truck hire (per tonne per km).

Load types (editable): small bags, pickup, truck. Each has a base charge, a hill rate, a plain
rate and a maximum weight. For small bags the base charge acts as the minimum.

Every distance row is marked hill or plain. Bhutan highways are hill; Indian roads are plain.

The visitor first picks one of two trip types:

- **Within Bhutan:** source and destination from the 20 dzongkhags, plus Gelephu and
  Phuentsholing as their own entries.
- **From India:** one of the listed routes: Siliguri, Jaigaon or Guwahati to Gelephu,
  or Jaigaon to Phuentsholing. These add the border note.

Distances within Bhutan (builder's call): admin holds the road stretches between
junctions and towns (about 45 rows, listed in
`2026-12-13-road-distances.md`, from the DoST road map of December 2023), and the site adds up the shortest way between any
two. This avoids typing 200+ pairs. India routes hold one km figure each.
A dzongkhag is measured from its main town. Same source and destination, or a place with
no known road figure, shows "Contact us".

For goods between southern towns the estimate uses the road through India (owner's choice
for Gelephu to Phuentsholing; applied also to Samdrup Jongkhar). These carry the border note.

No map service is used.

Page: a second estimator, "Transport and small bags", on `/calculator`, below the container one.
Admin: a new section on "Pricing & calculator".

## Constraints and builder's calls
- Range is formula result ±15%, editable in admin.
- Rates start blank. A blank rate shows "Contact us for a price". No invented rates.
- Distances come from `2026-12-13-road-distances.md`, editable in admin.
- Border routes add a note: customs, clearance and duties are not included.
- Over the maximum weight, or an unlisted route: "Contact us".
- The contact button carries route, load and weight into the enquiry message.
- Both themes must work. `php artisan view:cache` must pass.
- Tests cover every dzongkhag being reachable, the shortest way, the formula, blank rates, over-weight and the admin save.

## Needed from the owner
Base charge, hill rate, plain rate and maximum weight for each load type. The January 2012
RSTA notice (hill 7.05 medium, 7.84 heavy; plain 3.95 and 5.18, in Nu. per tonne per km) is a
reference only and is not put on the site unless the owner says so. These can be
entered in admin after the feature is live.
