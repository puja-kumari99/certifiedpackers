<?php
$svc = [
    'icon' => 'bi-airplane-fill',
    'tag' => 'Air Freight',
    'heading' => 'Domestic & International Air Cargo Services',
    'lead' => 'When commercial samples, urgent spares, or household baggage cannot wait several days on highways, we coordinate airport-to-airport and door-to-door air cargo across major Indian and global destinations.',
    'image' => 'assets/images/home/air-cargo.webp',
    'bullets' => [
        'Doorstep pickup near Delhi, Mumbai, Hyderabad, and major metro hubs',
        'Airport booking, security screening prep, and airway bill (AWB) paperwork',
        'Domestic priority air dispatch plus international freight forwarding',
        'Customs clearance support and last-mile delivery at destination',
    ],
    'overview_title' => 'Time-Bound Air Freight With Doorstep Collection & Delivery',
    'paragraphs' => [
        'Urgent engineering spares, medical kits, garments, and excess personal baggage often need same-day or next-flight uplift. Our air cargo desk collects boxes from your office or residence, packs them to airline carton rules, completes airway bill (AWB) paperwork, and coordinates terminal handover.',
        'Once the flight lands at the destination city, our local dispatch partner handles clearance and doorstep delivery without you waiting in cargo complex queues.',
    ],
    'features' => [
        ['icon' => 'bi-airplane-engines', 'title' => 'Domestic Air Links', 'text' => 'Priority uplift connecting major domestic airport hubs on commercial cargo flights.'],
        ['icon' => 'bi-globe-americas', 'title' => 'International Cargo', 'text' => 'Export and import air parcel coordination including basic customs documentation.'],
        ['icon' => 'bi-stopwatch-fill', 'title' => 'Fast Terminal Check', 'text' => 'Pre-screened strapping and airway billing to catch early departure slots.'],
        ['icon' => 'bi-door-closed', 'title' => 'Airport-to-Door', 'text' => 'Pickup at origin and final delivery straight to the recipient address.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
