<?php
$svc = [
    'icon' => 'bi-shield-check',
    'tag' => 'Transit Cover',
    'heading' => 'Optional Declared-Value Transit Insurance Services',
    'lead' => 'Even with careful 5-layer packing and closed containers, long highway or rail routes carry road and weather uncertainty. Optional transit insurance covers your declared shipment value cleanly.',
    'image' => 'assets/images/gallery/gallery6.webp',
    'bullets' => [
        'Optional transit cover calculated on your declared inventory value',
        'Clear goods value declaration prepared before dispatch',
        'Available for household moves, offices, vehicles, air & rail cargo',
        'Issued alongside written Bilty / Lorry Receipt (LR) & GST invoice',
    ],
    'overview_title' => 'How Optional Transit Insurance Works for Intercity Moves',
    'paragraphs' => [
        'Before pickup day, we ask if you want basic carrier liability or optional declared-value transit cover on your household goods, electronics, or vehicle. You fill out a simple declared-value inventory list showing key appliances and furniture values.',
        'Having that paperwork signed upfront alongside your Bilty (LR) and itemized GST invoice gives families and transferring corporate or bank employees clean protection if an unexpected highway incident ever occurs.',
    ],
    'features' => [
        ['icon' => 'bi-file-earmark-check', 'title' => 'Declared Value Sheet', 'text' => 'Itemized value listing prepared clearly before truck departure with no guesswork.'],
        ['icon' => 'bi-umbrella-fill', 'title' => 'Highway & Weather Cover', 'text' => 'Optional cover for transit accidents and unexpected road or weather events.'],
        ['icon' => 'bi-lightning', 'title' => 'Document Support', 'text' => 'Written Bilty (LR), GST invoice, and claim documentation support if needed.'],
        ['icon' => 'bi-globe2', 'title' => 'Road, Rail & Air', 'text' => 'Can be added across intercity containers, Rajdhani rail parcel, or air freight.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
