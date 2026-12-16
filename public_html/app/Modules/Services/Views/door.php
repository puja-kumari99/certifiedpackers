<?php
$svc = [
    'icon' => 'bi-door-open-fill',
    'tag' => 'Single-Point Move',
    'heading' => 'Door-to-Door Shifting Services Across India',
    'lead' => 'Hiring separate packing labor, a truck driver, and unloaders creates finger-pointing when something gets delayed. With door-to-door shifting, one supervisor handles the booking from pickup to delivery.',
    'image' => 'assets/images/gallery/gallery7.webp',
    'bullets' => [
        'Pre-move phone or video survey with one written itemized quote',
        '5-layer packing supplies brought directly to your apartment gate',
        'Feeder tempo or closed-body GPS container matched to street width',
        'GST invoice, Bilty / Lorry Receipt (LR), and destination unpacking',
    ],
    'overview_title' => 'How One-Coordinator Doorstep Moving Works',
    'paragraphs' => [
        'Instead of juggling multiple vendors at two ends of a move, your booking stays with one regional hub coordinator across Navi Mumbai, Delhi NCR, Noida, Gurugram, or Hyderabad. We bring corrugated sheets, bubble wrap, cartons, and tape right to your floor.',
        'At the drop city, our local crew unloads the truck, unpacks cartons into their labeled rooms, and reassembles dismantled beds or tables before final handover.',
    ],
    'features' => [
        ['icon' => 'bi-house-check', 'title' => 'Doorstep Pickup', 'text' => 'Packing crew arrives on schedule with full 5-layer packing material kits.'],
        ['icon' => 'bi-truck-front', 'title' => 'Direct Highway Transit', 'text' => 'Dedicated or shared closed containers with live GPS tracking along routes.'],
        ['icon' => 'bi-pin-map', 'title' => 'Single Point Contact', 'text' => 'Direct coordinator phone line and tracking updates until delivery finishes.'],
        ['icon' => 'bi-check2-all', 'title' => 'Unpack & Bed Assembly', 'text' => 'Basic reassembly and box placement inside each room at your destination.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
