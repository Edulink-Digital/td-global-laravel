<?php

// The rough transport estimate on /quote. Rates are blank until the company enters them in admin
// (Container package & rates); a blank rate shows "contact us" instead of a figure.
// Road distances: DoST "Road Network of Bhutan", December 2023 (docs/superpowers/specs/2026-12-13-road-distances.md).

return [
    // What a visitor can choose inside Bhutan. Other names in `roads` are junctions.
    'places' => ['Bumthang', 'Chhukha', 'Dagana', 'Gasa', 'Haa', 'Lhuentse', 'Mongar', 'Paro', 'Pema Gatshel', 'Punakha', 'Samdrup Jongkhar', 'Samtse', 'Sarpang', 'Thimphu', 'Trashigang', 'Trashi Yangtse', 'Trongsa', 'Tsirang', 'Wangdue Phodrang', 'Zhemgang', 'Gelephu', 'Phuentsholing'],

    // Percentage either side of the worked-out figure.
    'spread' => 15,

    // Rates are Nu. per tonne per km. `base` is the starting charge, and the minimum for small loads.
    'loads' => [
        ['key' => 'bags', 'name' => 'Small bags', 'base' => '', 'hillRate' => '', 'plainRate' => '', 'maxKg' => ''],
        ['key' => 'pickup', 'name' => 'Pickup', 'base' => '', 'hillRate' => '', 'plainRate' => '', 'maxKg' => ''],
        ['key' => 'truck', 'name' => 'Truck', 'base' => '', 'hillRate' => '', 'plainRate' => '', 'maxKg' => ''],
    ],

    // From a border town in India. Priced at the plain rate.
    'indiaRoutes' => [
        ['from' => 'Siliguri', 'to' => 'Gelephu', 'km' => 344],
        ['from' => 'Jaigaon', 'to' => 'Gelephu', 'km' => 204],
        ['from' => 'Guwahati', 'to' => 'Gelephu', 'km' => 250],
        ['from' => 'Jaigaon', 'to' => 'Phuentsholing', 'km' => 1],
    ],

    // Road stretches, usable both ways. `plain` marks a stretch through India: plain rate and a border note.
    'roads' => [
        ['from' => 'Thimphu', 'to' => 'Chuzom', 'km' => 28, 'plain' => false],
        ['from' => 'Thimphu', 'to' => 'Lobeysa', 'km' => 58, 'plain' => false],
        ['from' => 'Chuzom', 'to' => 'Bondey', 'km' => 18, 'plain' => false],
        ['from' => 'Bondey', 'to' => 'Paro', 'km' => 5, 'plain' => false],
        ['from' => 'Bondey', 'to' => 'Haa', 'km' => 62, 'plain' => false],
        ['from' => 'Chuzom', 'to' => 'Damchu', 'km' => 12, 'plain' => false],
        ['from' => 'Damchu', 'to' => 'Haa', 'km' => 62, 'plain' => false],
        ['from' => 'Damchu', 'to' => 'Chhukha', 'km' => 35, 'plain' => false],
        ['from' => 'Chhukha', 'to' => 'Chukha bridge', 'km' => 9, 'plain' => false],
        ['from' => 'Damchu', 'to' => 'Chukha bridge', 'km' => 24, 'plain' => false],
        ['from' => 'Chukha bridge', 'to' => 'Phuentsholing', 'km' => 83, 'plain' => false],
        ['from' => 'Phuentsholing', 'to' => 'Samtse', 'km' => 63, 'plain' => false],
        ['from' => 'Lobeysa', 'to' => 'Khuruthang', 'km' => 7, 'plain' => false],
        ['from' => 'Khuruthang', 'to' => 'Punakha', 'km' => 5, 'plain' => false],
        ['from' => 'Punakha', 'to' => 'Gasa', 'km' => 73, 'plain' => false],
        ['from' => 'Lobeysa', 'to' => 'Wangdue Phodrang', 'km' => 7, 'plain' => false],
        ['from' => 'Khuruthang', 'to' => 'Wangdue Phodrang', 'km' => 11, 'plain' => false],
        ['from' => 'Wangdue Phodrang', 'to' => 'Trongsa', 'km' => 121, 'plain' => false],
        ['from' => 'Wangdue Phodrang', 'to' => 'Chanchey', 'km' => 73, 'plain' => false],
        ['from' => 'Chanchey', 'to' => 'Tsirang', 'km' => 18, 'plain' => false],
        ['from' => 'Chanchey', 'to' => 'Dagana', 'km' => 89, 'plain' => false],
        ['from' => 'Tsirang', 'to' => 'Sarpang', 'km' => 57, 'plain' => false],
        ['from' => 'Sarpang', 'to' => 'Gelephu', 'km' => 33, 'plain' => false],
        ['from' => 'Trongsa', 'to' => 'Wangdigang', 'km' => 70, 'plain' => false],
        ['from' => 'Wangdigang', 'to' => 'Zhemgang', 'km' => 19, 'plain' => false],
        ['from' => 'Wangdigang', 'to' => 'Tingtibi', 'km' => 18, 'plain' => false],
        ['from' => 'Zhemgang', 'to' => 'Tingtibi', 'km' => 34, 'plain' => false],
        ['from' => 'Tingtibi', 'to' => 'Gelephu', 'km' => 96, 'plain' => false],
        ['from' => 'Trongsa', 'to' => 'Nangar', 'km' => 53, 'plain' => false],
        ['from' => 'Nangar', 'to' => 'Bumthang', 'km' => 14, 'plain' => false],
        ['from' => 'Nangar', 'to' => 'Kurizampa', 'km' => 146, 'plain' => false],
        ['from' => 'Kurizampa', 'to' => 'Mongar', 'km' => 24, 'plain' => false],
        ['from' => 'Kurizampa', 'to' => 'Lhuentse', 'km' => 77, 'plain' => false],
        ['from' => 'Mongar', 'to' => 'Lhuentse', 'km' => 77, 'plain' => false],
        ['from' => 'Mongar', 'to' => 'Trashigang', 'km' => 92, 'plain' => false],
        ['from' => 'Trashigang', 'to' => 'Trashi Yangtse', 'km' => 55, 'plain' => false],
        ['from' => 'Trashigang', 'to' => 'Tshelingore', 'km' => 107, 'plain' => false],
        ['from' => 'Tshelingore', 'to' => 'Pema Gatshel', 'km' => 22, 'plain' => false],
        ['from' => 'Tshelingore', 'to' => 'Samdrup Jongkhar', 'km' => 84, 'plain' => false],
        ['from' => 'Pema Gatshel', 'to' => 'Tshobaley', 'km' => 99, 'plain' => false],
        ['from' => 'Kurizampa', 'to' => 'Tshobaley', 'km' => 55, 'plain' => false],
        ['from' => 'Tshobaley', 'to' => 'Nganglam', 'km' => 35, 'plain' => false],
        ['from' => 'Nganglam', 'to' => 'Panbang', 'km' => 55, 'plain' => false],
        ['from' => 'Panbang', 'to' => 'Tingtibi', 'km' => 77, 'plain' => false],
        ['from' => 'Gelephu', 'to' => 'Phuentsholing', 'km' => 204, 'plain' => true],
        ['from' => 'Gelephu', 'to' => 'Samdrup Jongkhar', 'km' => 255, 'plain' => true],
        ['from' => 'Phuentsholing', 'to' => 'Samdrup Jongkhar', 'km' => 373, 'plain' => true],
    ],
];
