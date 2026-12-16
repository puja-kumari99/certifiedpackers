<?php
$states_arr = [
    [
        'title' => 'Maharashtra',
        'hub'   => 'Kharghar, Navi Mumbai HQ',
        'img'   => 'assets/images/state/maharashtra.webp',
        'href'  => 'maharashtra',
    ],
    [
        'title' => 'Delhi',
        'hub'   => 'Dwarka & Paschim Vihar',
        'img'   => 'assets/images/state/delhi.webp',
        'href'  => 'delhi',
    ],
    [
        'title' => 'Uttar Pradesh',
        'hub'   => 'Noida Hub',
        'img'   => 'assets/images/state/uttar-pradesh.webp',
        'href'  => 'uttar-pradesh',
    ],
    [
        'title' => 'Haryana',
        'hub'   => 'Gurugram (3 Branches)',
        'img'   => 'assets/images/state/haryana.webp',
        'href'  => 'haryana',
    ],
    [
        'title' => 'Telangana',
        'hub'   => 'Kondapur, Hyderabad',
        'img'   => 'assets/images/state/telangana.webp',
        'href'  => 'telangana',
    ],
];
?>
<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-animate="bottom" data-delay="1">
            <div>
                <span class="cp-eyebrow mb-2">Service Coverage</span>
                <h2 class="cp-display-h2 mb-1">All-India <strong class="fw-bold">Relocation Network</strong></h2>
                <p class="small text-muted mb-0">
                    Explore our 5 core branch states and pan-India corridors served by <?= esc($company3) ?>.
                </p>
            </div>
            <a href="<?= site_url('our-network') ?>" class="btn cp-btn-pill-white">
                <span>Explore all hubs</span>
                <span class="cp-arrow-badge"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 justify-content-center">
            <?php foreach ($states_arr as $idx => $cityItem): ?>
                <div class="col" data-animate="bottom" data-delay="<?= ($idx % 5) + 1 ?>">
                    <a href="<?= site_url('packers-movers-' . $cityItem['href'] . '-india') ?>" class="text-decoration-none d-block h-100">
                        <div class="cp-state-card bg-white h-100 d-flex flex-column">
                            <div class="overflow-hidden">
                                <img src="<?= base_url($cityItem['img']) ?>" alt="Packers and Movers in <?= esc($cityItem['title']) ?>" class="cp-state-img w-100" loading="lazy">
                            </div>
                            <div class="p-3 d-flex align-items-center justify-content-between gap-2 mt-auto">
                                <div class="min-w-0">
                                    <h3 class="h6 fw-bold text-dark mb-0 text-truncate"><?= esc($cityItem['title']) ?></h3>
                                    <div class="small text-muted text-truncate"><?= esc($cityItem['hub']) ?></div>
                                </div>
                                <i class="bi bi-arrow-up-right cp-text-blue small flex-shrink-0"></i>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
