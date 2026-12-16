<?php
$svc = [
    'icon' => 'bi-box-seam-fill',
    'tag' => 'Protective Packing',
    'heading' => '5-Layer Packing & Unpacking Services',
    'lead' => 'What happens on rough highways depends mostly on how items were wrapped before loading. We pack glassware, TVs, appliances, and wooden furniture with five layers and unbox cleanly at delivery.',
    'image' => 'assets/images/gallery/gallery4.webp',
    'bullets' => [
        'Corrugated roll sheets, bubble wrap, EPE foam, and waterproof film',
        'Custom wooden crates built for marble table tops and big LED TVs',
        'Room-by-room carton labeling so essential kitchen and work boxes open first',
        'Unpacking of cartons and basic setup at your new flat or office',
    ],
    'overview_title' => 'How Each Category Is Wrapped Before Truck Loading',
    'paragraphs' => [
        'Single cardboard cartons rarely survive long-distance highway vibration or humid monsoon weather. Our crew pairs each item with its matching protection: glass bowls wrapped piece by piece in bubble sheet, fridge and washing machine corners guarded with EPE foam, and wooden frames rolled in corrugated board.',
        'At the drop address, boxes are opened room by room according to the labels written at pickup so you find essentials without sorting a pile of unmarked cartons.',
    ],
    'features' => [
        ['icon' => 'bi-layers-fill', 'title' => 'Bubble & Foam Cushioning', 'text' => 'Bubble wrap and EPE foam sheets absorbing shock around glass, ceramics, and electronics.'],
        ['icon' => 'bi-droplet-half', 'title' => 'Waterproof Stretch Film', 'text' => 'Tight outer film barrier sealing cartons and sofas against rain, dust, and moisture.'],
        ['icon' => 'bi-tags-fill', 'title' => 'Room Labels & Checklists', 'text' => 'Clear carton numbering matched to your written inventory list for simple unpacking.'],
        ['icon' => 'bi-box2-heart', 'title' => 'Wooden Crate Support', 'text' => 'Rigid crating for glass center tables, large smart TVs, chandeliers, and marble slabs.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
