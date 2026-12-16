<?php
$svc = [
    'icon' => 'bi-car-front-fill',
    'tag' => 'Vehicle Transport',
    'heading' => 'Car & Two-Wheeler Transportation Across India',
    'lead' => 'We arrange pickup, loading, enclosed highway transport, and doorstep delivery for cars, SUVs, and two-wheelers—saving hundreds of kilometers of wear and highway driving fatigue.',
    'image' => 'assets/images/gallery/gallery8.webp',
    'bullets' => [
        'Enclosed hydraulic car carriers fitted with wheel stoppers and lashing belts',
        'Two-wheelers wrapped in foam, bubble sheet, and waterproof stretch film',
        'Signed pickup condition sheet noting odometer reading and body marks',
        'Clear documentation check (RC copy, valid insurance, PUC, and owner ID)',
    ],
    'overview_title' => 'Door-to-Door Car Carriers and Motorcycle Shifting',
    'paragraphs' => [
        'Before loading your car or bike, our coordinator fills out a pickup inspection sheet with you—noting fuel level, odometer reading, and existing body marks so there is clarity at both ends. For transport, keep only photocopies of your Registration Certificate (RC), valid insurance policy, PUC certificate, and an ID proof such as Aadhaar or driving licence.',
        'Cars are secured inside enclosed carriers using wheel chocks and belts, while scooters and motorcycles are cushioned around mirrors, headlamps, and fuel tanks before loading.',
    ],
    'features' => [
        ['icon' => 'bi-shield-lock', 'title' => 'Wheel Locks & Straps', 'text' => 'Cars locked inside enclosed trailers using wheel stoppers and heavy lashing belts.'],
        ['icon' => 'bi-bicycle', 'title' => 'Multi-Layer Bike Wrap', 'text' => 'Bubble wrap, foam sheet, corrugated cover, and stretch film around every two-wheeler.'],
        ['icon' => 'bi-clipboard2-check', 'title' => 'Condition & Document Log', 'text' => 'Pickup handover report paired with RC, insurance, PUC, and ID photocopies.'],
        ['icon' => 'bi-geo-alt', 'title' => 'GPS Tracking & Hub Network', 'text' => 'Regular carrier connections across Navi Mumbai, Delhi NCR, Noida, Gurugram, and Hyderabad.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
