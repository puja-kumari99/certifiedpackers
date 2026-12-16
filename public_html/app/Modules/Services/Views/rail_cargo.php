<?php
$svc = [
    'icon' => 'bi-train-front-fill',
    'tag' => 'Rail Parcel',
    'heading' => 'Rail Cargo & Rajdhani Express Train Parcel Services',
    'lead' => 'Indian Railways moves heavy cartons, two-wheelers, and urgent boxes faster than trucks across long metro routes—often overnight via Rajdhani Express without highway toll bottlenecks.',
    'image' => 'assets/images/gallery/gallery1.webp',
    'bullets' => [
        'Rajdhani Express and superfast mail/express railway parcel bookings',
        'Leased SLR / VPU rail parcel space for regular commercial consignments',
        'Waterproof strapping, gunny wrapping, and doorstep station drop',
        'Bilty / Railway Receipt documentation with destination doorstep delivery',
    ],
    'overview_title' => 'Station-to-Door Rajdhani Cargo & Railway Parcel Handling',
    'paragraphs' => [
        'Booking a parcel directly at crowded railway luggage counters can eat up an entire afternoon. Our crew picks up your boxed goods or bike from your home, wraps cartons in railway-compliant corrugated board and waterproof sheets, handles parcel office paperwork, and loads them before departure.',
        'Using Rajdhani Express and fast trunk rail routes connects metro hubs like Delhi, Mumbai, Hyderabad, Kolkata, and Bengaluru quickly on predictable train schedules.',
    ],
    'features' => [
        ['icon' => 'bi-lightning-fill', 'title' => 'Rajdhani Express Links', 'text' => 'Overnight parcel capacity on trunk Rajdhani and mail/express routes.'],
        ['icon' => 'bi-box2-fill', 'title' => 'SLR / VPU Parcel Lease', 'text' => 'Dedicated leased parcel space suited for commercial boxes and regular traders.'],
        ['icon' => 'bi-shield-check', 'title' => 'Railway Packing Wrap', 'text' => 'Heavy box strapping, waterproof sheeting, and cushioned two-wheeler wrapping.'],
        ['icon' => 'bi-broadcast', 'title' => 'Arrival & Last-Mile', 'text' => 'Train tracking and doorstep pickup from the destination parcel shed.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
