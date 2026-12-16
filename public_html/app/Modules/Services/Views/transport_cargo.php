<?php
$svc = [
    'icon' => 'bi-truck',
    'tag' => 'Road Containers',
    'heading' => 'Road Transport & Closed Container Cargo Services',
    'lead' => 'We move Full Truck Load (FTL) and shared Part Load (PTL) commercial cargo and household shipments across India inside lockable closed-body containers fitted with GPS tracking.',
    'image' => 'assets/images/gallery/gallery6.webp',
    'bullets' => [
        'Full Truck Load (FTL) dedicated containers and economical shared (PTL) loads',
        'Mini tempos alongside 14ft, 17ft, 20ft, 24ft & 32ft closed containers',
        'GPS-tracked highway routes with written Bilty / Lorry Receipt (LR) docs',
        'Combined road-plus-rail or road-plus-air movement when needed',
    ],
    'overview_title' => 'Matched Truck Sizes for Local Distribution & Long Highways',
    'paragraphs' => [
        'Overpaying for an oversized container when shifting ten office desks makes no sense—and cramming bulky inventory into a small tempo creates damage. We match load volume to the exact pickup tempo or closed-body highway container.',
        'Every commercial road shipment carries a documented Bilty / LR, itemized GST invoice, and real-time GPS updates checked by our branch dispatch desks.',
    ],
    'features' => [
        ['icon' => 'bi-box-seam', 'title' => 'FTL & Shared Part-Load', 'text' => 'Book a whole closed container for dedicated runs or share space for smaller lots.'],
        ['icon' => 'bi-diagram-3-fill', 'title' => 'Road, Rail & Air Links', 'text' => 'Flexible transfer onto fast Rajdhani rail or air freight where delivery is urgent.'],
        ['icon' => 'bi-geo-alt-fill', 'title' => 'GPS Highway Tracking', 'text' => 'Live truck location visibility and status checks on your consignment reference.'],
        ['icon' => 'bi-check-square-fill', 'title' => 'Bilty & GST Compliance', 'text' => 'Proper LR waybills, e-way bill coordination, and GST invoices for corporate accounts.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
