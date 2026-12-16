<?php
$svc = [
    'icon' => 'bi-heart-fill',
    'tag' => 'Living Cargo Care',
    'heading' => 'Plants & Pets Transportation Services',
    'lead' => 'Live potted plants and pets cannot ride inside dark, unventilated cargo trucks with heavy furniture. We plan separate breathable transport, hydration prep, and fastest routes for pets and indoor plants.',
    'image' => 'assets/images/gallery/gallery5.webp',
    'bullets' => [
        'Ventilated pet crates sized cleanly for dogs, cats, and small pets',
        'Watering, cool-hour dispatch, and scheduled rest breaks along road moves',
        'Breathable cartons and moisture-held soil wrapping for indoor plants',
        'Express road or air transit options to cut journey hours short',
    ],
    'overview_title' => 'Calm, Ventilated Transport Planned Around Weather & Travel Time',
    'paragraphs' => [
        'Most routine house-shifting trucks keep doors shut for days, which quickly overheats potted greens and leaves pets anxious. Instead, we pack tall planters in aerated side-open cartons with damp coco-peat wrap and schedule early-morning or air-conditioned transit when moving pets.',
        'Tell our coordinator about your pet\'s crate size, vaccination record, or how many plant pots you\'re moving so we schedule the shortest direct route cleanly.',
    ],
    'features' => [
        ['icon' => 'bi-wind', 'title' => 'Breathable Pet Crates', 'text' => 'Ventilated travel crates sized cleanly so pets can stand, turn, and lie comfortably.'],
        ['icon' => 'bi-droplet-fill', 'title' => 'Soil Moisture Retention', 'text' => 'Pots stabilized in aerated cartons with lightly watered soil wraps to prevent drying.'],
        ['icon' => 'bi-airplane', 'title' => 'Short Transit Windows', 'text' => 'Fast direct road or air routes minimizing hours spent away from your home.'],
        ['icon' => 'bi-person-heart', 'title' => 'Weather-Aware Dispatch', 'text' => 'Planned cool-hour travel and regular water checks along domestic corridors.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
