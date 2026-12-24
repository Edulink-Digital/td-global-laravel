<?php

// Container rates (full package, Kolkata to Gelephu), from the company's proposal. Prices are in Ngultrum.
// The prices are for staff reference only (admin > Container package): no public page may show them.
// A weight belongs to the first band whose `upTo` (metric tonnes) it does not exceed.

return [
    'sizes' => [
        [
            'key' => '20',
            'name' => '20 ft container',
            'bands' => [
                ['label' => '0 – 17 MT', 'upTo' => 17, 'price' => 154000],
                ['label' => '18 – 24 MT', 'upTo' => 24, 'price' => 165000],
                ['label' => '25 – 29 MT', 'upTo' => 29, 'price' => 183000],
                ['label' => '30 MT', 'upTo' => 30, 'price' => 220000],
            ],
        ],
        [
            'key' => '40',
            'name' => '40 ft container',
            'bands' => [
                ['label' => '0 – 19 MT', 'upTo' => 19, 'price' => 200000],
                ['label' => '20 – 25 MT', 'upTo' => 25, 'price' => 225000],
                ['label' => '26 – 31 MT', 'upTo' => 31, 'price' => 235000],
                ['label' => '32 – 40 MT', 'upTo' => 40, 'price' => 245000],
            ],
        ],
    ],
    'detentionPerNight' => 5000,
    'included' => [
        'Transportation from the port to the agreed unloading area',
        'Port clearance and transit customs clearance',
        'Port and customs handling',
        'Customs clearance at the destination',
        'Our service charges',
    ],
    'excluded' => [
        'Trans-shipment charges, if required',
        'Loading and unloading at destination, including machinery hire (can be added once the consignment arrives and the type and size of goods are known)',
        'Bhutan Customs service charges, at the system-generated actuals at the time of declaration',
        'Fees for restricted and prohibited items, where payable',
        'Approvals for restricted items and any other approvals required',
        'Insurance of goods',
        'Indian customs charges',
        'Transportation beyond the agreed unloading area',
    ],
    'terms' => [
        'Port and shipping-line charges, where applicable, are charged at actuals.',
        'Empty-container plot charges, where applicable, are charged at actuals.',
        'Vehicle detention is charged per night if the vehicle is held.',
        'Transportation rates are based on current diesel prices and may be revised if diesel prices change significantly.',
    ],
    'documents' => [
        'Authorisation letter to the shipping line for collecting the Delivery Order, if needed',
        'eCMS authorisation',
        'Commercial invoice',
        'Packing list',
        'Bill of lading',
        'Freight and insurance documents, if available',
        'Import licence, if required',
        'Certificate of origin',
        'Any other documents as required',
    ],
];
