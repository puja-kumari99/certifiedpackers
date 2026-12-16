<?php
$svc = [
    'icon' => 'bi-boxes',
    'tag' => 'Storage Bays',
    'heading' => 'Household Warehousing & Business Storage Services',
    'lead' => 'Flat handover delayed or renovating your home for a few months? Our CCTV-monitored, palletized storage bays keep packed household furniture and business inventory dry and safe until delivery.',
    'image' => 'assets/images/home/warehouse-storage.webp',
    'bullets' => [
        '24/7 CCTV surveillance and physical security at warehouse hubs',
        'Elevated pallet storage keeping wooden furniture off the floor',
        'Short-term weekly or extended monthly storage flexibility',
        'Doorstep pickup into storage and on-call delivery later',
    ],
    'overview_title' => 'Clean, Palletized Storage Between Move Dates',
    'paragraphs' => [
        'Sometimes move-out dates fall two weeks before the new apartment keys arrive. Keeping sofas, mattresses, and boxed cartons inside a relative\'s hallway rarely works well. We pack items in waterproof wrap, tag every carton against a written inventory, and place them onto raised pallets inside locked storage bays.',
        'When your new premises is ready in Navi Mumbai, Delhi NCR, Noida, Gurugram, or Hyderabad, just call your coordinator to schedule redelivery.',
    ],
    'features' => [
        ['icon' => 'bi-camera-video-fill', 'title' => '24/7 CCTV Monitoring', 'text' => 'Controlled facility gates, camera coverage, and regular security guards.'],
        ['icon' => 'bi-bug-fill', 'title' => 'Raised Pallet Stacking', 'text' => 'Dry indoor bays keeping cardboard boxes and wooden pieces off bare concrete floors.'],
        ['icon' => 'bi-upc-scan', 'title' => 'Numbered Inventory Tags', 'text' => 'Every carton and appliance listed on your receipt for quick retrieval on demand.'],
        ['icon' => 'bi-calendar-range', 'title' => 'Pay As Needed', 'text' => 'Flexible weekly and monthly stays with doorstep pickup and final delivery.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
