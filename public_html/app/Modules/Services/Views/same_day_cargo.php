<?php
$svc = [
    'icon' => 'bi-lightning-charge-fill',
    'tag' => 'Urgent Dispatch',
    'heading' => 'Same Day, Urgent Cargo & Pickup-Drop Courier Services',
    'lead' => 'When business samples, IT hardware, documents, or urgent household boxes have to arrive the same day, we assign a dedicated bike rider, pickup tempo, or direct air-link dispatch immediately.',
    'image' => 'assets/images/gallery/gallery7.webp',
    'bullets' => [
        'Same-day pickup and direct delivery inside Delhi NCR, Mumbai & Hyderabad',
        'Urgent point-to-point transport for electronics, spares, and cartons',
        'Committed pickup slots booked straight through our dispatch helpline',
        'Coordinated across our 8 regional branch desks with confirmation',
    ],
    'overview_title' => 'Direct Same-Day Pickup Without Multi-Hub Delays',
    'paragraphs' => [
        'Standard couriers route boxes through multiple sorting hubs overnight—even when pickup and drop are in the same metro region. Our same-day urgent cargo service skips intermediate stops: your shipment leaves straight from pickup in Dwarka, Paschim Vihar, Noida, Gurugram, Navi Mumbai, or Hyderabad toward the delivery address.',
        'For intercity urgent cartons that cannot wait for highway trucks, we pair same-day local pickup with next-flight air cargo dispatch.',
    ],
    'features' => [
        ['icon' => 'bi-clock-fill', 'title' => 'Same-Day Local Runs', 'text' => 'Rapid collection and same-day drop across metro and NCR city corridors.'],
        ['icon' => 'bi-bag-check-fill', 'title' => 'Direct Point-to-Point', 'text' => 'Dedicated tempo or courier runs skipping slow overnight sorting warehouses.'],
        ['icon' => 'bi-alarm-fill', 'title' => 'Urgent Commercial Boxes', 'text' => 'Suited for prototypes, spare parts, electronics, and event materials.'],
        ['icon' => 'bi-telephone-inbound', 'title' => 'Direct Helpline Desk', 'text' => 'Immediate dispatch check via phone or WhatsApp without ticket queues.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
