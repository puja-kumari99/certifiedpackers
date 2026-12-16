<?php
$svc = [
    'icon' => 'bi-arrow-down-up',
    'tag' => 'Careful Handling',
    'heading' => 'Supervised Loading & Unloading Services',
    'lead' => 'Double-door refrigerators, king-size beds, washing machines, and heavy wardrobes need trained hands and proper belts. A supervisor oversees pickup, truck stacking, and unloading.',
    'image' => 'assets/images/gallery/gallery1.webp',
    'bullets' => [
        'Hand trolleys, ramps, and lifting belts for bulky appliances',
        'Balanced floor-to-roof stacking inside closed transport vehicles',
        'Extra care around narrow staircases, lifts, and flat door frames',
        'Box count verified against the pickup inventory list at delivery',
    ],
    'overview_title' => 'Safe Truck Stacking and Stair Handling Without Rush',
    'paragraphs' => [
        'When boxes are piled randomly onto a truck bed, sharp braking can shift heavy cupboards onto fragile cartons. Our loaders place wrapped heavy furniture along the base and front wall, strap loads with cargo belts, and stack lighter kitchen cartons high.',
        'If your building is on the 3rd or 4th floor without a service lift, let us know during the survey so we assign the right crew count for steady, unhurried stair carrying.',
    ],
    'features' => [
        ['icon' => 'bi-person-check-fill', 'title' => 'Supervisor On Site', 'text' => 'One supervisor directs dismantling, stair carries, and closed container stacking.'],
        ['icon' => 'bi-cart-check', 'title' => 'Trolleys, Ramps & Belts', 'text' => 'Hand trucks and padded sliders keeping heavy fridges off marble floors and steps.'],
        ['icon' => 'bi-building-check', 'title' => 'Gate & Lift Coordination', 'text' => 'Crew follows society freight-lift hours and covers tight corners during movement.'],
        ['icon' => 'bi-list-check', 'title' => 'Count Verified at Drop', 'text' => 'Cartons and furniture pieces checked one by one against the original inventory list.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
