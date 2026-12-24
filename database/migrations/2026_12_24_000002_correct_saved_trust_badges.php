<?php

use App\Models\ContentOverride;
use App\Support\Content;
use Illuminate\Database\Migrations\Migration;

/**
 * Two shipped trust badges promised things the company does not state elsewhere (insurance is listed as not included).
 * A copy saved in the admin panel would keep them, so it gets the new wording too. Other badges are left alone.
 */
return new class extends Migration
{
    private const LABELS = ['Cargo insurance' => 'Documents checked early', 'Support 24/7' => 'Phone & WhatsApp support'];

    public function up(): void
    {
        $row = ContentOverride::find('site');
        if (! $row || empty($row->data['trustBadges'])) {
            return;
        }
        $data = $row->data;
        foreach ($data['trustBadges'] as $i => $badge) {
            $data['trustBadges'][$i]['label'] = self::LABELS[$badge['label'] ?? ''] ?? ($badge['label'] ?? '');
        }
        if ($data !== $row->data) {
            $row->update(['data' => $data]);
            Content::flush();
        }
    }
};
