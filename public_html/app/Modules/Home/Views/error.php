<?php
$errorQuickLinks = [
    ['label' => 'House Shifting', 'url' => 'home-shifting-services'],
    ['label' => 'Office Relocation', 'url' => 'office-shifting-services'],
    ['label' => 'Packing & Unpacking', 'url' => 'packing-unpacking-services'],
    ['label' => 'Loading & Unloading', 'url' => 'loading-unloading-services'],
    ['label' => 'Car & Bike Transport', 'url' => 'car-transportation-services'],
    ['label' => 'Air & Rail Cargo', 'url' => 'air-cargo-services'],
    ['label' => 'Warehousing & Storage', 'url' => 'warehousing-services'],
    ['label' => 'Transit Insurance', 'url' => 'transit-insurance-services'],
    ['label' => 'Track Consignment', 'url' => 'tracking'],
];
?>
<div class="cp-hero-outer cp-error-outer">
    <section class="cp-hero-stage cp-error-stage">
        <div class="container position-relative">
            <div class="mx-auto text-center cp-error-wrap">
                <div class="cp-error-kicker mb-3">Error 404</div>

                <h1 class="cp-error-title mb-3">
                    This page has<br>
                    <span class="cp-hero-sky">moved on.</span>
                </h1>

                <p class="cp-error-sub mx-auto mb-4 pb-1">
                    The page you were looking for isn't here. Try one of our shifting services below, or call our desk and we'll help straight away.
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-2 gap-sm-3 mb-4 pb-lg-2">
                    <a href="<?= site_url() ?>" class="btn cp-btn-pill-blue cp-hero-cta-btn">
                        <span>Back to home</span>
                        <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                    <a href="<?= $phonehtml ?>" class="btn cp-btn-pill-glass cp-hero-cta-btn">
                        <span>Call <?= esc($phone) ?></span>
                        <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-telephone-fill"></i></span>
                    </a>
                </div>

                <div class="cp-error-pill-cloud mx-auto">
                    <?php foreach ($errorQuickLinks as $qLink): ?>
                        <a href="<?= site_url($qLink['url']) ?>" class="cp-error-pill">
                            <?= esc($qLink['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</div>
