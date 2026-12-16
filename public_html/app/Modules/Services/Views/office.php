<?php
$svc = [
    'icon' => 'bi-briefcase-fill',
    'tag' => 'Office Relocation',
    'heading' => 'Office and Commercial Relocation Services',
    'lead' => 'Shifting an office means moving computers, server racks, conference tables, and active records without losing workdays. We schedule packing and truck loading around your off-hours or weekend.',
    'image' => 'assets/images/gallery/gallery3.webp',
    'bullets' => [
        'Evening or weekend moves so teams resume work Monday morning',
        'Bubble wrap, EPE foam, and wooden crates for monitors and servers',
        'Department-wise color tags so desks and files land on the right floor',
        'Direct coordination across Delhi NCR, Navi Mumbai, and Hyderabad',
    ],
    'overview_title' => 'Planned Desk, IT Equipment, and Archive Shifting',
    'paragraphs' => [
        'Office moves fall behind when cables get tangled or department cartons end up mixed together. Before packing begins, our supervisor walks the floor with your admin team to label every workstation, printer, and storage cabinet.',
        'Monitors, CPUs, and server units travel packed upright in cushioned cartons or wooden crates, while confidential HR and accounts files move inside sealed boxes with GST billing for company accounts.',
    ],
    'features' => [
        ['icon' => 'bi-pc-display', 'title' => 'Monitor & Server Care', 'text' => 'Screens and server hardware cushioned with foam sleeves, bubble wrap, and sealed crates.'],
        ['icon' => 'bi-folder-lock', 'title' => 'Labeled Records', 'text' => 'Sealed cartons tagged by department so accounts, HR, and legal folders stay separated.'],
        ['icon' => 'bi-clock-history', 'title' => 'Weekend Slots', 'text' => 'Overnight or Saturday-Sunday loading tuned around building freight-lift permissions.'],
        ['icon' => 'bi-tools', 'title' => 'Modular Desk Setup', 'text' => 'Dismantling and basic reassembly of conference tables and workstation frames.'],
    ],
];
echo view('Modules\Services\Views\_service_detail', ['svc' => $svc]);
