<?php

// Blog articles (ported from src/content/articles.ts).

return [
    [
        'slug' => 'invoice-and-packing-list-must-match',
        'title' => 'Why your commercial invoice and packing list must match',
        'category' => 'Documentation',
        'excerpt' => 'Mismatched quantities, weights or descriptions are among the most common reasons a shipment is held for inspection.',
        'date' => '2026-09-01',
        'author' => '[Author name]',
        'image' => 'svcDocs',
        'body' => [
            [
                'paragraphs' => [
                    'Customs officers compare your documents against each other before they ever look at the goods. When the commercial invoice says one thing and the packing list says another, the shipment is likely to be queried, held or physically inspected — and storage charges keep running while it waits.',
                ],
            ],
            [
                'heading' => 'What to check before you ship',
                'paragraphs' => [
                    'Go through both documents line by line and confirm that these agree:',
                ],
                'list' => [
                    'Number of packages and the type of packaging',
                    'Gross and net weights',
                    'Item descriptions — specific enough to classify, not just “parts” or “samples”',
                    'Consignee, shipper and invoice numbers',
                    'Currency and Incoterms',
                ],
            ],
            [
                'heading' => 'Fixing a mismatch',
                'paragraphs' => [
                    'If you spot a discrepancy after the goods have left, tell your broker straight away. It is usually far quicker to correct a document before lodgement than to explain it once customs has raised a query.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'hs-codes-explained',
        'title' => 'HS codes explained: getting tariff classification right',
        'category' => 'Compliance',
        'excerpt' => 'The Harmonized System code on your declaration decides the duty you pay — and whether any permits apply.',
        'date' => '2026-08-18',
        'author' => '[Author name]',
        'image' => 'svcImport',
        'body' => [
            [
                'paragraphs' => [
                    'The Harmonized System (HS) is an international product nomenclature maintained by the World Customs Organization. The first six digits are shared by participating countries; each country then adds its own digits for national tariff and statistical purposes.',
                ],
            ],
            [
                'heading' => 'Why the code matters',
                'paragraphs' => [
                    'The code determines the duty rate, whether import or export permits are needed, and whether a trade-agreement preference can apply. An incorrect code can mean paying too much duty — or too little, which can lead to penalties later.',
                ],
            ],
            [
                'heading' => 'Tips for classifying correctly',
                'paragraphs' => [
                    'Classification follows legal interpretation rules, not just product names. In practice:',
                ],
                'list' => [
                    'Describe what the product is made of, what it does and how it is used',
                    'Keep specification sheets and photos on file',
                    'Use the same code consistently for the same product',
                    'Ask your broker, or your customs authority, for a ruling when a product is unusual',
                ],
            ],
        ],
    ],
    [
        'slug' => 'avoid-storage-charges',
        'title' => 'Five ways to avoid dry port storage charges',
        'category' => 'Planning',
        'excerpt' => 'Most storage and detention costs come from delays that start with paperwork. Here is how to keep cargo moving.',
        'date' => '2026-08-04',
        'author' => '[Author name]',
        'image' => 'heroDock',
        'body' => [
            [
                'paragraphs' => [
                    'Dry ports and border warehouses typically allow a limited free-storage period, after which daily charges apply. Transporters may also charge detention when a truck is kept waiting beyond an agreed time. The good news: most of these costs are avoidable with a little preparation.',
                ],
                'list' => [
                    'Send your documents to your broker before the truck reaches the border or the flight arrives',
                    'Confirm permits and licences are in place well ahead of shipping',
                    'Pay duties and taxes promptly once they are assessed',
                    'Book collection or onward transport before release',
                    'Keep contact details for the consignee up to date so queries are answered fast',
                ],
            ],
        ],
    ],
    [
        'slug' => 'how-import-clearance-works',
        'title' => 'How import clearance works, step by step',
        'category' => 'Guides',
        'excerpt' => 'From the supplier\'s invoice to the day your goods are released: what happens at each stage and what you can do to keep it moving.',
        'date' => '2026-11-24',
        'author' => '[Author name]',
        'image' => 'svcImport',
        'body' => [
            [
                'paragraphs' => [
                    'Import clearance is the process of declaring your goods to customs, paying any duties and taxes due, and having the goods released so you can collect them. The exact forms and rules are set by the customs authority, so always confirm current requirements before you ship. The stages below are the same for most commercial consignments.',
                ],
            ],
            [
                'heading' => 'The usual stages',
                'paragraphs' => [
                    'In most cases a clearance follows this order:',
                ],
                'list' => [
                    'Agree the terms with your supplier and ask for the commercial invoice, packing list and transport document',
                    'Classify the goods under the correct HS code and check whether any permits are needed',
                    'Prepare and lodge the import declaration with the supporting documents',
                    'Customs reviews the declaration and may ask questions or inspect the goods',
                    'Pay the duties and taxes that are assessed',
                    'Goods are released and collected or sent on to your premises',
                ],
            ],
            [
                'heading' => 'Where delays usually start',
                'paragraphs' => [
                    'Most holds come from the paperwork, not the goods: documents that do not agree with each other, a vague item description, or a missing permit. Sending your documents to your clearing agent before the cargo moves gives time to fix problems while the goods are still on the way.',
                ],
            ],
            [
                'heading' => 'What to prepare early',
                'paragraphs' => [
                    'Ask your agent for a checklist for your product. Having the supplier documents, product details and any permits ready before arrival is the single most useful thing you can do to avoid storage charges.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'how-export-clearance-works',
        'title' => 'How export clearance works: a guide for exporters',
        'category' => 'Guides',
        'excerpt' => 'An export declaration, the right permits and a clean document set are what let your cargo cross the border on schedule.',
        'date' => '2026-11-22',
        'author' => '[Author name]',
        'image' => 'svcExport',
        'body' => [
            [
                'paragraphs' => [
                    'Exporting means declaring your goods to customs before they leave the country and showing that you have any permits or certificates the goods or the destination require. Rules differ by product and by destination, so check the current requirements for your goods before you commit to a delivery date.',
                ],
            ],
            [
                'heading' => 'What an exporter needs to have ready',
                'paragraphs' => [
                ],
                'list' => [
                    'A commercial invoice and packing list that agree with each other',
                    'The correct HS code for each product',
                    'Any export permit, licence or certificate that applies to the goods',
                    'Transport booking details and the carrier\'s cut-off time',
                    'Documents the buyer\'s country needs, such as a certificate of origin when requested',
                ],
            ],
            [
                'heading' => 'Plan around the carrier\'s cut-off',
                'paragraphs' => [
                    'Declarations need to be lodged and accepted before the carrier\'s cut-off, or the cargo can miss its departure. Working backwards from the departure date and giving your agent the documents early leaves room for questions.',
                ],
            ],
            [
                'heading' => 'Talk to your agent before you quote',
                'paragraphs' => [
                    'Permits and certificates can take time to arrange. Asking what is required before you agree a delivery date with the buyer avoids promising something the paperwork cannot meet.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'import-documents-checklist',
        'title' => 'Import documents checklist: what to send your clearing agent',
        'category' => 'Documentation',
        'excerpt' => 'A practical list of the papers most consignments need, and what each one is used for.',
        'date' => '2026-11-20',
        'author' => '[Author name]',
        'image' => 'docsReview',
        'body' => [
            [
                'paragraphs' => [
                    'The exact set depends on your goods, but most commercial imports need the same core documents. Sending them together, and early, is the quickest way to a smooth clearance. Ask your agent to confirm the list for your product.',
                ],
            ],
            [
                'heading' => 'The core documents',
                'paragraphs' => [
                ],
                'list' => [
                    'Commercial invoice: the value, terms of sale and a clear description of each item',
                    'Packing list: packages, weights and contents, matching the invoice',
                    'Transport document: bill of lading, airway bill or truck consignment note',
                    'Import permit or licence, where the goods are controlled',
                    'Certificate of origin, when you want to claim a trade-agreement preference',
                    'Product specifications or catalogues that help with classification',
                ],
            ],
            [
                'heading' => 'Common mistakes',
                'paragraphs' => [
                    'The most frequent problems are totals that differ between the invoice and the packing list, descriptions such as "parts" or "samples" that cannot be classified, and a consignee name that differs between documents. Read all of them side by side before you send them. Our guide on matching your commercial invoice and packing list covers this in more detail.',
                ],
            ],
            [
                'heading' => 'Keep copies',
                'paragraphs' => [
                    'Keep a digital copy of everything you submit. If customs raises a question months later, you will be glad to have them.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'incoterms-explained',
        'title' => 'Incoterms explained: who pays for what in a shipment',
        'category' => 'Guides',
        'excerpt' => 'EXW, FOB, CIF, DAP and DDP describe where the seller\'s responsibility ends. They also affect the value customs sees.',
        'date' => '2026-11-18',
        'author' => '[Author name]',
        'image' => 'svcLogistics',
        'body' => [
            [
                'paragraphs' => [
                    'Incoterms are standard trade terms published by the International Chamber of Commerce. Each one says who arranges and pays for transport, insurance and clearance, and where the risk passes from seller to buyer. The term on your invoice also helps customs work out the value of the goods, so it should be stated clearly.',
                ],
            ],
            [
                'heading' => 'The terms you will see most often',
                'paragraphs' => [
                ],
                'list' => [
                    'EXW (Ex Works): the buyer collects from the seller\'s premises and handles almost everything',
                    'FOB (Free On Board): the seller delivers the goods on board the vessel at the port of departure',
                    'CIF (Cost, Insurance and Freight): the seller pays freight and insurance to the destination port',
                    'DAP (Delivered At Place): the seller delivers to a named place, and the buyer clears the goods',
                    'DDP (Delivered Duty Paid): the seller delivers and pays import duties and taxes',
                ],
            ],
            [
                'heading' => 'Choosing a term',
                'paragraphs' => [
                    'The right term depends on who is better placed to arrange transport and clearance. If you are importing and want control over clearance, terms where you handle the import side often make sense. Tell your clearing agent which term is on the invoice so the declaration is prepared correctly. Check the current Incoterms rules on the International Chamber of Commerce website for the full definitions.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'shipping-machinery-and-equipment',
        'title' => 'Shipping machinery and equipment: clearance and handling tips',
        'category' => 'Industries',
        'excerpt' => 'Heavy, high-value and often oversized: what importers of machinery should plan for before the goods arrive.',
        'date' => '2026-11-16',
        'author' => '[Author name]',
        'image' => 'svcTariff',
        'body' => [
            [
                'paragraphs' => [
                    'Machinery and industrial equipment are usually heavy, valuable and sometimes oversized, so clearance and handling both need planning. Good preparation on the documents and on the unloading side saves time and cost.',
                ],
            ],
            [
                'heading' => 'Before the goods ship',
                'paragraphs' => [
                ],
                'list' => [
                    'Get a detailed invoice that names the machine, model and key specifications',
                    'Classify each machine and any separate spare parts correctly',
                    'Check whether any permits or technical approvals apply',
                    'Ask the supplier for packing details, including weight and dimensions of each piece',
                ],
            ],
            [
                'heading' => 'At the border and on delivery',
                'paragraphs' => [
                    'Heavy items may need a crane or special equipment to unload, and oversized loads may need extra planning for the route. Tell your agent the weights and dimensions early so transport and unloading can be arranged to match the expected release. We can also hold goods in storage if your site is not ready.',
                ],
            ],
            [
                'heading' => 'Keep the paperwork consistent',
                'paragraphs' => [
                    'Machines are often shipped in several parts. Make sure each package is listed on the packing list and that the invoice describes the complete set, so customs can match what arrives to what was declared.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'importing-food-and-agricultural-goods',
        'title' => 'Importing food and agricultural goods: what to know before you order',
        'category' => 'Industries',
        'excerpt' => 'Food, plants and animal products are regulated. Starting the approval process before you place the order avoids held cargo.',
        'date' => '2026-11-14',
        'author' => '[Author name]',
        'image' => 'heroDock',
        'body' => [
            [
                'paragraphs' => [
                    'Food, plants, animals and other agricultural goods are regulated in Bhutan by the Bhutan Agriculture and Food Regulatory Authority (BAFRA). Alongside the usual customs paperwork, these goods can need additional approvals or inspection. The requirements depend on the product, so confirm what applies before you order.',
                ],
            ],
            [
                'heading' => 'Questions to ask before you order',
                'paragraphs' => [
                ],
                'list' => [
                    'Is the product allowed, and does it need an import permit or approval?',
                    'What documents does the supplier need to provide, such as health or origin certificates?',
                    'How is the product packed and labelled, and does the label meet the requirements?',
                    'How quickly must the goods be collected, especially if they are perishable?',
                ],
            ],
            [
                'heading' => 'Why timing matters',
                'paragraphs' => [
                    'Perishable goods lose value while they wait. Sending the product details and supplier documents to your clearing agent before you order or ship lets us tell you what is needed, prepare the applications and coordinate with the authorities and customs so the consignment is not held at the border.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'shipping-construction-materials',
        'title' => 'Shipping construction materials: planning clearance and delivery',
        'category' => 'Industries',
        'excerpt' => 'Bulk loads, mixed items and tight project schedules: how to keep building materials moving from the border to the site.',
        'date' => '2026-11-12',
        'author' => '[Author name]',
        'image' => 'heroRoad',
        'body' => [
            [
                'paragraphs' => [
                    'Construction projects depend on materials arriving when the work needs them. Bulk loads and mixed consignments need clear documents and a transport plan that matches the release date.',
                ],
            ],
            [
                'heading' => 'Documents for mixed consignments',
                'paragraphs' => [
                    'A single truck can carry many different items. List each one on the invoice and packing list with a precise description, quantity and weight, so each can be classified under the right HS code. Vague lines such as "building materials" are the most common cause of questions.',
                ],
            ],
            [
                'heading' => 'Match transport to release',
                'paragraphs' => [
                    'Because the same team can handle both clearance and transport, the truck can be booked to match the expected release instead of waiting for it. If the site is not ready to receive the goods, storage is an option so you do not pay for an idle truck.',
                ],
            ],
            [
                'heading' => 'Plan for the schedule',
                'paragraphs' => [
                    'Share your delivery window with your agent from the start. Knowing the project\'s dates helps us order the steps so the critical materials are cleared first.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'clearing-cargo-through-gelephu',
        'title' => 'Clearing cargo through Gelephu: what importers and exporters should know',
        'category' => 'Border & ports',
        'excerpt' => 'Gelephu is a gateway for cargo between Bhutan and India. A short guide to how goods typically move, and how a local agent helps.',
        'date' => '2026-11-10',
        'author' => '[Author name]',
        'image' => 'aboutMountainRoad',
        'body' => [
            [
                'paragraphs' => [
                    'Gelephu, in Gelephu Mindfulness City, sits on the southern border with India and is a key crossing for trade. Cargo usually arrives by road, and goods may wait at a dry port or yard until they are cleared. This is general guidance; rules, hours and procedures can change, so confirm current details before you ship.',
                ],
            ],
            [
                'heading' => 'How cargo typically moves',
                'paragraphs' => [
                ],
                'list' => [
                    'Goods travel by truck from the supplier or port of entry to the border',
                    'The declaration is lodged and the documents are checked',
                    'Customs may inspect the goods or ask questions',
                    'Duties and taxes are paid and the goods are released',
                    'The cargo continues to the consignee, or into storage if needed',
                ],
            ],
            [
                'heading' => 'Cargo from other countries',
                'paragraphs' => [
                    'Cargo to or from countries other than India usually moves through Indian territory in transit. This adds a transit leg with its own customs documents, so tell your agent the origin or destination country and the route before the cargo leaves.',
                ],
            ],
            [
                'heading' => 'Why a local agent helps',
                'paragraphs' => [
                    'A clearing agent based in Gelephu Mindfulness City knows the local procedures and can be at the border when the cargo arrives. That means documents are checked before the truck reaches the border and questions are answered quickly, so goods are not left waiting.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'choosing-a-clearing-agent',
        'title' => 'How to choose a clearing agent: what to look for',
        'category' => 'Guides',
        'excerpt' => 'Clear communication, document checks and honest timelines matter more than the lowest quote.',
        'date' => '2026-11-08',
        'author' => '[Author name]',
        'image' => 'aboutTruck',
        'body' => [
            [
                'paragraphs' => [
                    'A clearing agent files your declarations, deals with customs and keeps your cargo moving. The right one saves you time and money; the wrong one can leave goods waiting at the border. A few questions help you choose.',
                ],
            ],
            [
                'heading' => 'Questions to ask',
                'paragraphs' => [
                ],
                'list' => [
                    'Do you check my documents before the cargo arrives?',
                    'Who will be my point of contact, and how will you keep me updated?',
                    'Can you handle transport and storage as well as clearance?',
                    'What is included in your fee, and what could cost extra?',
                    'Do you have experience with my type of goods?',
                ],
            ],
            [
                'heading' => 'Look past the price',
                'paragraphs' => [
                    'A low quote is no help if a mismatch in the documents leads to storage charges. Ask how the agent prevents problems, not just what they charge. A clear, written scope and regular status updates are good signs.',
                ],
            ],
            [
                'heading' => 'Ask for a quote',
                'paragraphs' => [
                    'The easiest way to compare is to send the same shipment details to each agent and see how they respond. You can request a free quote from us with your goods, route and timing.',
                ],
            ],
        ],
    ],
];
