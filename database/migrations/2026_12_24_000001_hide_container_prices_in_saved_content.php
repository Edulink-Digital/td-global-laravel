<?php

use App\Models\ContentOverride;
use App\Support\Content;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

/**
 * Container prices left the public site and the cost calculator became Get Quote. Text saved in the admin panel sits on
 * top of the shipped files, so a saved copy of the old wording would keep the prices and the old links alive. This
 * updates only those pieces and leaves every other edit alone. Rates in `containers.sizes` stay: they are staff-only.
 */
return new class extends Migration
{
    private const PRICE = '/Nu\.?\s*\d/u';

    /** Shipped package lines that named one route, and their general wording. */
    private const GENERIC = [
        'Transportation from Kolkata to the Gelephu MDP area or the designated unloading area in Gelephu' => 'Transportation from the port to the agreed unloading area',
        'Kolkata clearance, and India and Bhutan customs clearance' => 'Port clearance and transit customs clearance',
        'Port and customs handling at Kolkata' => 'Port and customs handling',
        'Gelephu customs clearance (Bhutan)' => 'Customs clearance at the destination',
        'Transportation beyond Gelephu Town / MDP' => 'Transportation beyond the agreed unloading area',
    ];

    public function up(): void
    {
        $before = [];
        foreach (ContentOverride::query()->whereIn('name', ['site', 'home', 'pages', 'containers', 'faq'])->get() as $row) {
            $old = (array) $row->data;
            $new = $this->{$row->name}($old);
            if ($new !== $old) {
                $before[$row->name] = $old;
                $new === [] ? $row->delete() : $row->update(['data' => $new]);
            }
        }
        if ($before) {
            Storage::disk('local')->put('content-before-get-quote.json', json_encode($before, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
        Content::flush();
    }

    /** Menus and footer: the calculator link becomes Get Quote, "Pricing" becomes "What's included". */
    private function site(array $data): array
    {
        foreach (['primaryNav', 'companyNav', 'footerLinks', 'footerSecondary'] as $menu) {
            if (! isset($data[$menu])) {
                continue;
            }
            foreach ($data[$menu] as $i => $item) {
                $href = $item['href'] ?? '';
                if ($href === '/calculator' || ($href === '/quote' && ($item['label'] ?? '') === 'Request a quote')) {
                    $data[$menu][$i] = ['label' => 'Get Quote', 'href' => '/quote'] + $item;
                } elseif ($href === '/pricing' && ($item['label'] ?? '') === 'Pricing') {
                    $data[$menu][$i]['label'] = 'What’s included';
                }
            }
        }

        return $data;
    }

    private function home(array $data): array
    {
        $fresh = collect(Content::defaults('home')['slides'])->firstWhere('eyebrow', 'Free quote');
        foreach ($data['slides'] ?? [] as $i => $slide) {
            if (($slide['cta']['href'] ?? '') === '/calculator') {
                $data['slides'][$i] = ['photos' => $slide['photos'] ?? $fresh['photos']] + $fresh;
            }
        }
        unset($data['sections']['calculator'], $data['sections']['pricing']);

        return $data;
    }

    private function pages(array $data): array
    {
        unset($data['calculator'], $data['pricing']);
        if (($data['quote']['title'] ?? '') === 'Request a free quote') {
            unset($data['quote']['title']);
        }

        return $data;
    }

    private function containers(array $data): array
    {
        foreach (['included', 'excluded', 'terms', 'documents'] as $list) {
            foreach ($data[$list] ?? [] as $i => $line) {
                if (isset(self::GENERIC[$line])) {
                    $data[$list][$i] = self::GENERIC[$line];
                } elseif (preg_match(self::PRICE, (string) $line)) {
                    $data[$list][$i] = str_contains(mb_strtolower($line), 'detention')
                        ? 'Vehicle detention is charged per night if the vehicle is held.'
                        : trim((string) preg_replace('/Nu\.?\s*[\d,]+/u', 'a charge confirmed in your quote', $line));
                }
            }
        }

        return $data;
    }

    private function faq(array $data): array
    {
        $answer = collect(Content::defaults('faq'))->firstWhere('question', 'How much does clearing cost?')['answer'];
        foreach ($data as $i => $item) {
            if (preg_match(self::PRICE, $item['answer'] ?? '') || str_contains(mb_strtolower($item['answer'] ?? ''), 'cost calculator')) {
                $data[$i]['answer'] = $answer;
            }
        }

        return $data;
    }
};
