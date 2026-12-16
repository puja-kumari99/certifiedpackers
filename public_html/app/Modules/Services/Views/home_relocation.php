<?php
$svc = [
    'icon' => 'bi-house-door-fill',
    'tag' => 'Household Shifting',
    'heading' => 'Household Shifting Services Across India',
    'lead' => 'Moving a 1 RK apartment, a 2BHK flat, or an entire house involves dismantling beds, protecting glass and electronics, and lining up the right truck. We handle each step cleanly from survey to unloading.',
    'image' => 'assets/images/gallery/gallery2.webp',
    'bullets' => [
        '5-layer packing for TVs, fridges, furniture, and kitchen crockery',
        'Feeder tempos for tight streets and GPS-tracked closed containers',
        'Written GST invoice, packing list, and Bilty / Lorry Receipt (LR)',
        'Stair-handling and long-carry details noted upfront on the quote',
    ],
    'overview_title' => 'How House Shifting Works From Video Survey to Unloading',
    'paragraphs' => [
        'Good packing stops almost every moving headache before the truck even starts. Our crew brings corrugated rolls, bubble wrap, EPE foam sheets, waterproof stretch film, and strong carton boxes so plates, monitors, and wooden panels stay cushioned.',
        'At pickup, our carpenters dismantle heavy beds and dining tables. And when the closed container reaches your new address, items are carried inside, heavy furniture is reassembled, and cartons are placed in the rooms labeled on pickup day.',
    ],
    'features' => [
        ['icon' => 'bi-box-seam', 'title' => '5-Layer Packing', 'text' => 'Bubble wrap for glass and screens, plus corrugated sheets, foam, and stretch film against rain.'],
        ['icon' => 'bi-truck', 'title' => 'Closed Container Fleet', 'text' => 'Lockable closed-body containers with GPS tracking, paired with mini tempos where lanes are narrow.'],
        ['icon' => 'bi-arrow-down-up', 'title' => 'Stairs, Lifts & Reassembly', 'text' => 'Crew coordinates society lift hours, handles 3rd or 4th-floor stairs cleanly, and reassembles beds.'],
        ['icon' => 'bi-shield-check', 'title' => 'GST, Bilty & Cover', 'text' => 'Written estimate plus Bilty (LR) and GST invoice for employee transfer claims, and optional transit insurance.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
